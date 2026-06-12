const SftpClient = require('ssh2-sftp-client');
const path = require('path');
const fs = require('fs');

const config = {
    host: process.env.PCH_SFTP_HOST,
    port: Number(process.env.PCH_SFTP_PORT || 22),
    username: process.env.PCH_SFTP_USER,
    password: process.env.PCH_SFTP_PASSWORD,
    readyTimeout: 60000,
};

const LOCAL_DIR = process.env.PCH_LOCAL_DIR || process.cwd();
const REMOTE_DIR = process.env.PCH_REMOTE_DIR;

if (!config.host || !config.username || !config.password || !REMOTE_DIR) {
    throw new Error('Set PCH_SFTP_HOST, PCH_SFTP_USER, PCH_SFTP_PASSWORD, and PCH_REMOTE_DIR before deploying.');
}

// Directories to exclude from upload
const EXCLUDE_DIRS = new Set([
    'node_modules',
    '.git',
    '.github',
    'tests',
]);

// Files to exclude
const EXCLUDE_FILES = new Set([
    'pch_deployment.zip',
    'deploy.cjs',
    'deploy.py',
    'deploy.js',
    'ssh_test.exp',
    '.phpunit.result.cache',
    'package-lock.json',
]);

// Get all files recursively
function getAllFiles(dirPath, basePath = '') {
    const files = [];
    const entries = fs.readdirSync(dirPath, { withFileTypes: true });
    
    for (const entry of entries) {
        const relativePath = basePath ? `${basePath}/${entry.name}` : entry.name;
        const fullPath = path.join(dirPath, entry.name);
        
        if (entry.isDirectory()) {
            if (EXCLUDE_DIRS.has(entry.name)) continue;
            // Skip storage subdirs that shouldn't be uploaded
            if (relativePath === 'storage/framework/cache/data') continue;
            if (relativePath === 'storage/framework/sessions') continue;
            if (relativePath === 'storage/framework/views') continue;
            if (relativePath === 'storage/logs') continue;
            
            files.push({ type: 'dir', relativePath, fullPath });
            files.push(...getAllFiles(fullPath, relativePath));
        } else {
            if (EXCLUDE_FILES.has(entry.name)) continue;
            files.push({ type: 'file', relativePath, fullPath, size: fs.statSync(fullPath).size });
        }
    }
    
    return files;
}

async function main() {
    const sftp = new SftpClient();
    
    try {
        console.log('Connecting to server...');
        await sftp.connect(config);
        console.log('Connected!\n');
        
        // Collect all files
        console.log('Scanning local files...');
        const allItems = getAllFiles(LOCAL_DIR);
        const dirs = allItems.filter(f => f.type === 'dir');
        const files = allItems.filter(f => f.type === 'file');
        const totalSize = files.reduce((sum, f) => sum + f.size, 0);
        console.log(`Found ${dirs.length} directories and ${files.length} files (${(totalSize / 1024 / 1024).toFixed(1)} MB)\n`);
        
        // Create directories first
        console.log('Creating directories...');
        for (const dir of dirs) {
            const remotePath = `${REMOTE_DIR}/${dir.relativePath}`;
            const exists = await sftp.exists(remotePath);
            if (!exists) {
                await sftp.mkdir(remotePath, true);
                process.stdout.write(`  Created: ${dir.relativePath}\n`);
            }
        }
        console.log('Directories ready.\n');
        
        // Upload files
        console.log('Uploading files...');
        let uploaded = 0;
        let skipped = 0;
        let errors = 0;
        
        for (const file of files) {
            const remotePath = `${REMOTE_DIR}/${file.relativePath}`;
            
            try {
                // Check if remote file exists and has same size
                let remoteExists = false;
                try {
                    const stat = await sftp.stat(remotePath);
                    if (stat.size === file.size) {
                        remoteExists = true;
                    }
                } catch (e) {
                    // File doesn't exist remotely
                }
                
                if (remoteExists) {
                    skipped++;
                    if (skipped % 100 === 0) {
                        process.stdout.write(`  Skipped ${skipped} unchanged files...\r`);
                    }
                    continue;
                }
                
                await sftp.put(file.fullPath, remotePath);
                uploaded++;
                const pct = ((uploaded + skipped) / files.length * 100).toFixed(1);
                process.stdout.write(`  [${pct}%] Uploaded: ${file.relativePath} (${(file.size / 1024).toFixed(1)} KB)\n`);
            } catch (err) {
                errors++;
                console.error(`  ERROR: ${file.relativePath} - ${err.message}`);
            }
        }
        
        console.log(`\n=== Deployment Complete ===`);
        console.log(`Uploaded: ${uploaded} files`);
        console.log(`Skipped (unchanged): ${skipped} files`);
        console.log(`Errors: ${errors} files`);
        
        // Verify critical files
        console.log('\n=== Verification ===');
        const criticalFiles = [
            'vendor/autoload.php',
            'public/index.php',
            'public/.htaccess',
            '.htaccess',
            '.env',
            'artisan',
            'database/database.sqlite',
            'public/build/manifest.json',
            'bootstrap/app.php',
        ];
        
        for (const f of criticalFiles) {
            const remotePath = `${REMOTE_DIR}/${f}`;
            const exists = await sftp.exists(remotePath);
            console.log(`  ${exists ? '✓' : '✗'} ${f}`);
        }
        
    } catch (err) {
        console.error('Fatal error:', err.message);
    } finally {
        await sftp.end();
        console.log('\nConnection closed.');
    }
}

main();
