import QRCode from 'qrcode';
import './dashboard.js';

document.addEventListener('DOMContentLoaded', function () {
    const loanQrCanvas = document.getElementById('loanRequestQr');

    if (loanQrCanvas) {
        QRCode.toCanvas(loanQrCanvas, loanQrCanvas.dataset.qrValue, {
            width: 220,
            margin: 2,
            color: {
                dark: '#173c2b',
                light: '#ffffff',
            },
        }).then(function () {
            document.getElementById('loanQrStatus').textContent = 'Siap dipindai.';
        }).catch(function (error) {
            document.getElementById('loanQrStatus').textContent = 'QR tidak dapat ditampilkan. Muat ulang halaman untuk mencoba kembali.';
            console.error('Gagal membuat QR pengajuan peminjaman.', error);
        });
    }

    const printLoanQr = document.getElementById('printLoanQr');
    if (printLoanQr) {
        printLoanQr.addEventListener('click', function () {
            document.body.classList.add('printing-loan-qr');
            window.print();
        });

        window.addEventListener('afterprint', function () {
            document.body.classList.remove('printing-loan-qr');
        });
    }

    document.querySelectorAll('.password-wrapper').forEach(function (wrapper) {

        const passwordInput = wrapper.querySelector('input[type="password"]');
        const togglePassword = wrapper.querySelector('.password-toggle');

        if (!passwordInput || !togglePassword) {
            return;
        }

        togglePassword.addEventListener('click', function () {

            const isPasswordHidden = passwordInput.type === 'password';
            passwordInput.type = isPasswordHidden ? 'text' : 'password';
            togglePassword.textContent = isPasswordHidden ? 'Sembunyikan' : 'Lihat';
            togglePassword.setAttribute('aria-pressed', String(isPasswordHidden));

        });

    });
});
