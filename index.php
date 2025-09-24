<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Автосканирование QR-кодов</title>
    <script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: Arial, sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh; padding: 20px; display: flex; justify-content: center; align-items: center;
        }
        .container { 
            background: white; border-radius: 15px; padding: 30px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.2); max-width: 400px; width: 100%; text-align: center;
        }
        h1 { color: #333; margin-bottom: 20px; }
        #video { width: 100%; height: 300px; border-radius: 10px; border: 3px solid #ddd; }
        #result { 
            background: #f8f9fa; padding: 15px; border-radius: 8px; margin-top: 20px; 
            min-height: 60px; border-left: 4px solid #667eea;
        }
        .success { background: #d4edda !important; border-left-color: #28a745 !important; }
        .error { background: #f8d7da !important; border-left-color: #dc3545 !important; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📷 Автосканировщик QR-кодов</h1>
        <video id="video" autoplay muted playsinline></video>
        <div id="result">Наведите камеру на QR-код...</div>
    </div>

    <script>
        const video = document.getElementById('video');
        const resultDiv = document.getElementById('result');
        
        async function startAutoScan() {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({ 
                    video: { facingMode: "environment" } 
                });
                video.srcObject = stream;
                
                const canvas = document.createElement('canvas');
                const context = canvas.getContext('2d');
                
                function scanFrame() {
                    if (video.readyState === video.HAVE_ENOUGH_DATA) {
                        canvas.width = video.videoWidth;
                        canvas.height = video.videoHeight;
                        context.drawImage(video, 0, 0, canvas.width, canvas.height);
                        const imageData = context.getImageData(0, 0, canvas.width, canvas.height);
                        const code = jsQR(imageData.data, imageData.width, imageData.height);
                        
                        if (code) {
                            resultDiv.innerHTML = `
                                <h3>✅ QR-код распознан!</h3>
                                <p><strong>Содержимое:</strong> ${code.data}</p>
                                ${isURL(code.data) ? 
                                    `<a href="${code.data}" target="_blank" style="color: blue;">📎 Открыть ссылку</a>` : 
                                    '📋 Текст/информация'}
                            `;
                            resultDiv.className = 'success';
                        }
                    }
                    requestAnimationFrame(scanFrame);
                }
                scanFrame();
                
            } catch (error) {
                resultDiv.innerHTML = '❌ Ошибка доступа к камере: ' + error.message;
                resultDiv.className = 'error';
            }
        }
        
        function isURL(text) {
            try { new URL(text); return true; } catch { return false; }
        }
        
        window.onload = startAutoScan;
    </script>
</body>
</html>
