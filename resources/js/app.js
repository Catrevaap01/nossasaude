import './bootstrap';
import { Html5QrcodeScanner } from "html5-qrcode";

const scanner = new Html5QrcodeScanner("reader", {
  fps: 10,
  qrbox: 250
});

scanner.render(
  (qrCodeMessage) => {
    alert(`QR Code Lido: ${qrCodeMessage}`);
    scanner.clear();
  },
  (error) => {
    console.warn(`Erro ao ler: ${error}`);
  }
);
