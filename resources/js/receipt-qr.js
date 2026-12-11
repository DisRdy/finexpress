import QRCode from 'qrcode';

export async function renderReceiptQRCodes(root = document) {
    const targets = root.querySelectorAll('.fin-receipt-a6 .receipt-qr-img[data-qr-url]');

    await Promise.all(
        Array.from(targets).map(async (img) => {
            const url = img.getAttribute('data-qr-url');
            if (!url || img.dataset.qrRenderedUrl === url) {
                return;
            }

            try {
                const dataUrl = await QRCode.toDataURL(url, {
                    width: 256,
                    margin: 2,
                    errorCorrectionLevel: 'M',
                    color: {
                        dark: '#0F172A',
                        light: '#FFFFFF',
                    },
                });
                img.src = dataUrl;
                img.dataset.qrRenderedUrl = url;
            } catch (error) {
                console.error('Failed to generate receipt QR code:', error);
            }
        })
    );
}

window.renderReceiptQRCodes = renderReceiptQRCodes;

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        renderReceiptQRCodes();
    });
} else {
    renderReceiptQRCodes();
}
