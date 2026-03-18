<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta RUC | SUNAT API</title>
    <!-- Google Fonts for Modern Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="app-container">
        <!-- Header -->
        <header class="app-header">
            <div class="logo">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM11 19.93C7.05 19.43 4 16.05 4 12C4 7.95 7.05 4.57 11 4.07V19.93ZM13 4.07C16.95 4.57 20 7.95 20 12C20 16.05 16.95 19.43 13 19.93V4.07Z" fill="var(--primary)"/>
                </svg>
                <h1>Consulta RUC</h1>
            </div>
            <p class="subtitle">Búsqueda rápida y precisa de contribuyentes</p>
        </header>

        <!-- Search Card -->
        <main class="main-card">
            <form id="searchForm" class="search-form">
                <div class="input-group">
                    <label for="rucInput" class="sr-only">Ingrese RUC</label>
                    <input type="text" id="rucInput" name="ruc" placeholder="Ingrese número de RUC..." pattern="[0-9]{11}" title="El RUC debe tener 11 dígitos" required autocomplete="off" maxlength="11">
                    <button type="submit" id="searchBtn" class="btn-primary">
                        <span class="btn-text">Buscar</span>
                        <div class="loader-spinner" id="loader"></div>
                    </button>
                </div>
                <div id="error-message" class="error-message"></div>
            </form>
        </main>

        <!-- Result Container -->
        <div id="resultContainer" class="result-container hidden">
            <div class="result-header">
                <h2>Resultado de la Búsqueda</h2>
                <button id="resetBtn" class="btn-icon" title="Nueva búsqueda">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                </button>
            </div>
            
            <div class="result-grid">
                <!-- RUC & Name -->
                <div class="result-item full-width highlight-item">
                    <span class="label">Número de RUC:</span>
                    <span class="value main-value" id="val-ruc-name">-</span>
                </div>
                
                <!-- Status & Condition (Colored) -->
                <div class="result-item status-box">
                    <span class="label">Estado del Contribuyente:</span>
                    <span class="value badge" id="val-estado">-</span>
                </div>
                <div class="result-item status-box">
                    <span class="label">Condición del Contribuyente:</span>
                    <span class="value badge" id="val-condicion">-</span>
                </div>

                <!-- Commercial Name -->
                <div class="result-item full-width">
                    <span class="label">Nombre Comercial:</span>
                    <span class="value" id="val-comercial">-</span>
                </div>

                <!-- Addresses and other info -->
                <div class="result-item full-width">
                    <span class="label">Domicilio Fiscal:</span>
                    <span class="value" id="val-direccion">-</span>
                </div>
                
                <div class="result-item">
                    <span class="label">Departamento:</span>
                    <span class="value" id="val-departamento">-</span>
                </div>
                
                <div class="result-item">
                    <span class="label">Provincia/Distrito:</span>
                    <span class="value" id="val-provdist">-</span>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchForm = document.getElementById('searchForm');
        const rucInput = document.getElementById('rucInput');
        const errorMessage = document.getElementById('error-message');
        const resultContainer = document.getElementById('resultContainer');
        const resetBtn = document.getElementById('resetBtn');

        searchForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const ruc = rucInput.value.trim();
            
            // Validation
            if (!/^[0-9]{11}$/.test(ruc)) {
                showError("El RUC debe tener exactamente 11 dígitos numéricos.");
                return;
            }

            hideError();
            hideResult();
            searchForm.classList.add('loading');

            try {
                // Using our backend PHP API
                const response = await fetch(`api.php?ruc=${ruc}`);
                const result = await response.json();

                if (result.success && result.data) {
                    renderData(result.data);
                } else {
                    showError(result.message || "No se encontró información para el RUC ingresado.");
                }
            } catch (error) {
                console.error("Error fetching data:", error);
                showError("Error de conexión. Asegúrese de que el servidor esté activo.");
            } finally {
                searchForm.classList.remove('loading');
            }
        });

        resetBtn.addEventListener('click', () => {
            hideResult();
            rucInput.value = '';
            rucInput.focus();
        });

        function renderData(data) {
            // Compose Values
            const fullName = `${data.ruc} - ${data.razonSocial}`;
            
            document.getElementById('val-ruc-name').textContent = fullName;
            document.getElementById('val-comercial').textContent = data.razonSocial; // Sometimes commercial name is same as social reason if no explicit commercial name
            document.getElementById('val-direccion').textContent = data.direccion || "-";
            
            const dep = data.departamento || "-";
            const prov = data.provincia ? `${data.provincia} / ${data.distrito || '-'}` : "-";
            document.getElementById('val-departamento').textContent = dep;
            document.getElementById('val-provdist').textContent = prov;

            // Render Status Badges
            const estadoEl = document.getElementById('val-estado');
            const condicionEl = document.getElementById('val-condicion');
            
            estadoEl.textContent = data.estado || "-";
            estadoEl.className = 'value badge ' + getBadgeClass(data.estado);
            
            condicionEl.textContent = data.condicion || "-";
            condicionEl.className = 'value badge ' + getBadgeClass(data.condicion);

            // Show Container
            resultContainer.classList.remove('hidden');
            resultContainer.style.display = 'block';
            
            // Small delay to trigger CSS transition
            setTimeout(() => {
                resultContainer.style.opacity = '1';
                resultContainer.style.transform = 'translateY(0)';
            }, 10);
        }

        function getBadgeClass(status) {
            if (!status) return '';
            const lower = status.toLowerCase();
            if (lower.includes('activo') || lower.includes('habido')) return 'activo';
            if (lower.includes('baja') || lower.includes('no habido')) return 'baja';
            if (lower.includes('suspendido')) return 'suspendido';
            return '';
        }

        function showError(msg) {
            errorMessage.textContent = msg;
            errorMessage.style.display = 'block';
        }

        function hideError() {
            errorMessage.style.display = 'none';
            errorMessage.textContent = '';
        }

        function hideResult() {
            resultContainer.classList.add('hidden');
            setTimeout(() => {
                if(resultContainer.classList.contains('hidden')) {
                    resultContainer.style.display = 'none';
                }
            }, 400); // match transition duration
        }
    });
    </script>
</body>
</html>
