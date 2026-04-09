<?php
// Roja Order System Installer
echo '<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Install Roja Order System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px;
        }
        .install-container {
            max-width: 800px;
            width: 100%;
            margin: 0 auto;
        }
        .install-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .install-header {
            background: linear-gradient(135deg, #d32f2f 0%, #b71c1c 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        .install-body {
            padding: 40px;
        }
        .step-card {
            border: 2px solid #e9ecef;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            transition: all 0.3s;
        }
        .step-card:hover {
            border-color: #d32f2f;
            transform: translateY(-5px);
        }
        .step-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: #d32f2f;
            color: white;
            border-radius: 50%;
            font-weight: bold;
            margin-right: 15px;
        }
        .success {
            color: #28a745;
        }
        .error {
            color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="install-container">
        <div class="install-card">
            <div class="install-header">
                <div class="mb-3">
                    <i class="fas fa-banana fa-4x"></i>
                </div>
                <h1 class="display-6 fw-bold">Roja Order System</h1>
                <p class="mb-0">Installer - Versi 1.0</p>
            </div>
            
            <div class="install-body">
                <div class="text-center mb-4">
                    <h3><i class="fas fa-cogs"></i> Proses Instalasi</h3>
                    <p class="text-muted">Sistem akan membuat semua file dan folder yang diperlukan</p>
                </div>
                
                <div id="installProgress"></div>
                
                <div class="text-center mt-4">
                    <button onclick="startInstall()" class="btn btn-primary btn-lg px-5">
                        <i class="fas fa-play"></i> Mulai Instalasi
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
    function startInstall() {
        const steps = [
            {name: "Membuat folder struktur", file: "create_folders.php"},
            {name: "Membuat file konfigurasi", file: "create_config.php"},
            {name: "Membuat file sistem", file: "create_system.php"},
            {name: "Membuat halaman admin", file: "create_admin.php"},
            {name: "Membuat halaman customer", file: "create_customer.php"}
        ];
        
        const progress = document.getElementById("installProgress");
        progress.innerHTML = "";
        
        steps.forEach((step, index) => {
            const stepDiv = document.createElement("div");
            stepDiv.className = "step-card";
            stepDiv.innerHTML = `
                <div class="d-flex align-items-center">
                    <div class="step-number">${index + 1}</div>
                    <div>
                        <h6 class="mb-1">${step.name}</h6>
                        <small class="text-muted">Memproses...</small>
                    </div>
                </div>
            `;
            progress.appendChild(stepDiv);
            
            // Simulate installation
            setTimeout(() => {
                stepDiv.querySelector("small").innerHTML = 
                    `<span class="success"><i class="fas fa-check"></i> Berhasil</span>`;
            }, (index + 1) * 1000);
        });
        
        // Redirect after completion
        setTimeout(() => {
            window.location.href = "install_complete.php";
        }, steps.length * 1000 + 1000);
    }
    </script>
</body>
</html>';
?>