const SftpClient = require('ssh2-sftp-client');

const config = {
    host: process.env.PCH_SFTP_HOST,
    port: Number(process.env.PCH_SFTP_PORT || 22),
    username: process.env.PCH_SFTP_USER,
    password: process.env.PCH_SFTP_PASSWORD,
    readyTimeout: 30000,
};

const REMOTE_DIR = process.env.PCH_REMOTE_DIR;

if (!config.host || !config.username || !config.password || !REMOTE_DIR) {
    throw new Error('Set PCH_SFTP_HOST, PCH_SFTP_USER, PCH_SFTP_PASSWORD, and PCH_REMOTE_DIR before deploying.');
}

async function main() {
    const sftp = new SftpClient();
    
    try {
        console.log('Connecting...');
        await sftp.connect(config);
        console.log('Connected!\n');
        
        // Create required storage directories
        const requiredDirs = [
            'storage/framework/views',
            'storage/framework/cache',
            'storage/framework/cache/data',
            'storage/framework/sessions',
            'storage/logs',
            'bootstrap/cache',
        ];
        
        console.log('Creating required directories...');
        for (const dir of requiredDirs) {
            const remotePath = `${REMOTE_DIR}/${dir}`;
            const exists = await sftp.exists(remotePath);
            if (!exists) {
                await sftp.mkdir(remotePath, true);
                console.log(`  Created: ${dir}`);
            } else {
                console.log(`  Already exists: ${dir}`);
            }
        }
        
        // Create .gitignore in each storage dir to keep them
        const gitignore = "*\n!.gitignore\n";
        const gitignoreDirs = [
            'storage/framework/views',
            'storage/framework/cache',
            'storage/framework/sessions',
            'storage/logs',
        ];
        
        for (const dir of gitignoreDirs) {
            const remotePath = `${REMOTE_DIR}/${dir}/.gitignore`;
            try {
                await sftp.put(Buffer.from(gitignore), remotePath);
                console.log(`  Placed .gitignore in ${dir}`);
            } catch (e) {
                console.log(`  .gitignore already in ${dir}`);
            }
        }
        
        // Verify the full directory structure
        console.log('\n=== Verification ===');
        const checkPaths = [
            'storage',
            'storage/framework',
            'storage/framework/views',
            'storage/framework/cache',
            'storage/framework/sessions',
            'storage/logs',
            'bootstrap/cache',
            'vendor/autoload.php',
            '.env',
            'public/index.php',
            'public/.htaccess',
            '.htaccess',
            'database/database.sqlite',
        ];
        
        for (const p of checkPaths) {
            const remotePath = `${REMOTE_DIR}/${p}`;
            const exists = await sftp.exists(remotePath);
            console.log(`  ${exists ? '✓' : '✗'} ${p}`);
        }
        
        console.log('\nDone!');
        
    } catch (err) {
        console.error('Error:', err.message);
    } finally {
        await sftp.end();
    }
}

main();
