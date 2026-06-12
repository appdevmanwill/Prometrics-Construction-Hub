const SftpClient = require('ssh2-sftp-client');

const config = {
    host: process.env.PCH_SFTP_HOST,
    port: Number(process.env.PCH_SFTP_PORT || 22),
    username: process.env.PCH_SFTP_USER,
    password: process.env.PCH_SFTP_PASSWORD,
    readyTimeout: 30000,
};

const LOCAL_DIR = process.env.PCH_LOCAL_DIR || process.cwd();
const REMOTE_DIR = process.env.PCH_REMOTE_DIR;

if (!config.host || !config.username || !config.password || !REMOTE_DIR) {
    throw new Error('Set PCH_SFTP_HOST, PCH_SFTP_USER, PCH_SFTP_PASSWORD, and PCH_REMOTE_DIR before deploying.');
}

async function main() {
    const sftp = new SftpClient();

    try {
        console.log('Connecting...');
        await sftp.connect(config);

        await sftp.put(`${LOCAL_DIR}/.env`, `${REMOTE_DIR}/.env`);
        console.log('Uploaded .env');

        try {
            await sftp.delete(`${REMOTE_DIR}/public/test.php`);
            console.log('Removed public/test.php diagnostic file');
        } catch (err) {
            console.log('public/test.php was not present');
        }

        console.log('\nProduction deployment finalized.');
    } catch (err) {
        console.error('Error:', err.message);
    } finally {
        await sftp.end();
    }
}

main();
