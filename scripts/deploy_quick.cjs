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

const FILES_TO_UPLOAD = [
    'public/build/manifest.json',
];

// get all files in public/build/assets
const assetsDir = path.join(LOCAL_DIR, 'public/build/assets');
if (fs.existsSync(assetsDir)) {
    for (const file of fs.readdirSync(assetsDir)) {
        FILES_TO_UPLOAD.push(`public/build/assets/${file}`);
    }
}

async function main() {
    const sftp = new SftpClient();
    try {
        await sftp.connect(config);
        console.log('Connected!');
        
        for (const relativePath of FILES_TO_UPLOAD) {
            const localPath = path.join(LOCAL_DIR, relativePath);
            const remotePath = `${REMOTE_DIR}/${relativePath}`;
            
            if (fs.existsSync(localPath)) {
                console.log(`Uploading ${relativePath}...`);
                await sftp.put(localPath, remotePath);
            }
        }
        
        console.log('Done!');
    } catch (e) {
        console.error(e);
    } finally {
        await sftp.end();
    }
}

main();
