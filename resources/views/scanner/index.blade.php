<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>QR Scanner</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Scanner styling */
        #qr-reader {
            border: none !important;
        }
        #qr-reader video {
            border-radius: 0.5rem;
            width: 100% !important;
            height: auto !important;
        }
        #qr-reader__dashboard {
            display: none !important;
        }
        #qr-reader__camera_selection {
            margin-top: 1rem;
        }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Simple Header with Back Button -->
    <div class="bg-gradient-to-r from-primary to-secondary shadow-lg sticky top-0 z-50">
        <div class="px-4 py-4 flex items-center justify-between">
            <button onclick="window.history.back()" class="flex items-center gap-2 text-text-dark hover:text-accent transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <span class="font-semibold">Back</span>
            </button>
            <h1 class="text-xl font-bold text-text-dark">QR Scanner</h1>
            <div class="w-16"></div> <!-- Spacer for centering -->
        </div>
    </div>

    <!-- Main Content -->
    <main class="p-4 max-w-2xl mx-auto">
        <!-- Event Selection -->
        <div class="bg-white rounded-xl shadow-lg mb-4">
            <div class="p-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Select Event</label>
                <select id="eventSelect" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary text-base">
                    <option value="">Choose an event...</option>
                    @foreach($events as $event)
                        <option value="{{ $event->id }}" {{ $selectedEvent && $selectedEvent->id == $event->id ? 'selected' : '' }}>
                            {{ $event->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div id="scannerSection" class="{{ $selectedEvent ? '' : 'hidden' }}">
            <!-- QR Scanner -->
            <div class="bg-white rounded-xl shadow-lg mb-4">
                <div class="p-4">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-bold text-gray-900">Scan QR Code</h3>
                        <button id="switchCameraBtn" onclick="switchCamera()" class="hidden px-3 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            Switch
                        </button>
                    </div>
                    
                    <!-- Camera View -->
                    <div class="mb-4 flex justify-center">
                        <div id="qr-reader" class="w-full max-w-sm rounded-lg overflow-hidden shadow-inner bg-gray-900"></div>
                    </div>
                    
                    <!-- Status Messages -->
                    <div id="scanStatus" class="hidden mb-4"></div>
                    
                    <!-- Camera Instructions -->
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-lg p-3 text-center">
                        <p class="text-sm text-blue-900 font-medium">
                            📷 Point camera at QR code
                        </p>
                    </div>
                </div>
            </div>

            <!-- Event Statistics -->
            <div class="bg-white rounded-xl shadow-lg mb-4">
                <div class="p-4">
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Statistics</h3>
                    <div id="eventStats" class="space-y-3">
                        <!-- Stats will be loaded here -->
                    </div>
                </div>
            </div>

            <!-- Recent Check-ins -->
            <div class="bg-white rounded-xl shadow-lg mb-4">
                <div class="p-4">
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Recent Check-ins</h3>
                    <div id="recentCheckins" class="space-y-2">
                        <!-- Recent check-ins will be loaded here -->
                    </div>
                </div>
            </div>

            <!-- Check-in Results -->
            <div id="checkinResults" class="hidden">
                <div class="bg-white rounded-xl shadow-lg">
                    <div class="p-4">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Check-in Result</h3>
                        <div id="resultContent"></div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Include QR Code Scanner Library -->
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

    <script>
        let html5Qrcode = null;
        let currentEventId = null;
        let isScanning = false;
        let availableCameras = [];
        let currentCameraIndex = 0;

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', function() {
            const eventSelect = document.getElementById('eventSelect');
            if (eventSelect.value) {
                selectEvent(eventSelect.value);
            }

            eventSelect.addEventListener('change', function() {
                if (this.value) {
                    selectEvent(this.value);
                } else {
                    document.getElementById('scannerSection').classList.add('hidden');
                    stopScanner();
                }
            });
        });

        function selectEvent(eventId) {
            currentEventId = eventId;
            document.getElementById('scannerSection').classList.remove('hidden');
            loadEventStats();
            initializeScanner();
        }

        async function initializeScanner() {
            await stopScanner(); // Stop any existing scanner

            // Check if on mobile
            const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
            
            // Get container width
            const container = document.getElementById('qr-reader');
            const containerWidth = container.offsetWidth;
            
            // Responsive QR box size - 80% of container width, max 300px
            const qrboxSize = Math.min(containerWidth * 0.8, 300);

            console.log('Initializing scanner...');
            console.log('Is mobile:', isMobile);
            console.log('Container width:', containerWidth);
            console.log('QR box size:', qrboxSize);

            try {
                html5Qrcode = new Html5Qrcode("qr-reader");
                
                const config = {
                    fps: 10,
                    qrbox: qrboxSize,
                    aspectRatio: 1.0
                };

                // Get cameras
                availableCameras = await Html5Qrcode.getCameras();
                console.log('Available cameras:', availableCameras);
                
                if (availableCameras && availableCameras.length > 0) {
                    // Show switch button if multiple cameras
                    if (availableCameras.length > 1) {
                        document.getElementById('switchCameraBtn').classList.remove('hidden');
                    }
                    
                    // Use back camera on mobile by default
                    let cameraId = availableCameras[0].id;
                    currentCameraIndex = 0;
                    
                    if (isMobile && availableCameras.length > 1) {
                        // Try to find back camera
                        const backCameraIndex = availableCameras.findIndex(device => 
                            device.label.toLowerCase().includes('back') || 
                            device.label.toLowerCase().includes('rear') ||
                            device.label.toLowerCase().includes('environment')
                        );
                        if (backCameraIndex !== -1) {
                            cameraId = availableCameras[backCameraIndex].id;
                            currentCameraIndex = backCameraIndex;
                            console.log('Using back camera:', availableCameras[backCameraIndex].label);
                        }
                    }
                    
                    // Start scanning
                    await html5Qrcode.start(
                        cameraId,
                        config,
                        (decodedText, decodedResult) => {
                            console.log('QR Code scanned:', decodedText);
                            if (!isScanning) {
                                isScanning = true;
                                processQRCode(decodedText);
                                // Reset after 2 seconds
                                setTimeout(() => {
                                    isScanning = false;
                                }, 2000);
                            }
                        },
                        (errorMessage) => {
                            // Ignore scan errors (too verbose)
                        }
                    );
                    
                    console.log('Scanner started successfully');
                    showStatus('success', 'Camera ready! Point at QR code to scan.');
                    
                    // Hide status after 3 seconds
                    setTimeout(() => {
                        const statusDiv = document.getElementById('scanStatus');
                        if (statusDiv) {
                            statusDiv.classList.add('hidden');
                        }
                    }, 3000);
                } else {
                    showStatus('error', 'No cameras found. Please check your device.');
                }
                
            } catch (error) {
                console.error('Scanner initialization error:', error);
                showStatus('error', 'Failed to start camera: ' + error.message + '. Please check camera permissions.');
            }
        }

        async function stopScanner() {
            if (html5Qrcode && html5Qrcode.isScanning) {
                try {
                    await html5Qrcode.stop();
                    console.log('Scanner stopped');
                } catch (error) {
                    console.error('Error stopping scanner:', error);
                }
            }
            html5Qrcode = null;
            isScanning = false;
        }

        async function switchCamera() {
            if (availableCameras.length < 2) {
                showStatus('info', 'No other camera available');
                return;
            }

            try {
                // Stop current scanner
                await stopScanner();
                
                // Switch to next camera
                currentCameraIndex = (currentCameraIndex + 1) % availableCameras.length;
                const nextCamera = availableCameras[currentCameraIndex];
                
                console.log('Switching to camera:', nextCamera.label);
                showStatus('info', 'Switching camera...');
                
                // Get container width for QR box size
                const container = document.getElementById('qr-reader');
                const containerWidth = container.offsetWidth;
                const qrboxSize = Math.min(containerWidth * 0.8, 300);
                
                const config = {
                    fps: 10,
                    qrbox: qrboxSize,
                    aspectRatio: 1.0
                };
                
                // Start with new camera
                html5Qrcode = new Html5Qrcode("qr-reader");
                await html5Qrcode.start(
                    nextCamera.id,
                    config,
                    (decodedText, decodedResult) => {
                        if (!isScanning) {
                            isScanning = true;
                            processQRCode(decodedText);
                            setTimeout(() => { isScanning = false; }, 2000);
                        }
                    },
                    (errorMessage) => {
                        // Ignore scan errors
                    }
                );
                
                showStatus('success', 'Camera switched successfully');
                setTimeout(() => {
                    document.getElementById('scanStatus').classList.add('hidden');
                }, 2000);
                
            } catch (error) {
                console.error('Error switching camera:', error);
                showStatus('error', 'Failed to switch camera: ' + error.message);
            }
        }

        function processManualInput() {
            const input = document.getElementById('manualInput');
            const value = input.value.trim();

            if (!value) {
                showStatus('error', 'Please paste QR code data first.');
                return;
            }

            console.log('Manual input received:', value);
            console.log('Input length:', value.length);

            // Try to parse as JSON to validate
            try {
                const data = JSON.parse(value);
                console.log('Parsed JSON:', data);

                // Validate required fields
                if (!data.participant_id || !data.event_id || !data.token || !data.signature) {
                    showStatus('error', 'Invalid QR code format. Missing required fields.');
                    return;
                }

                processQRCode(value);
                input.value = '';
            } catch (e) {
                console.error('JSON parse error:', e);
                showStatus('error', 'Invalid QR code format. Expected JSON data. Error: ' + e.message);
            }
        }

        function processQRCode(qrData) {
            if (!currentEventId) {
                showStatus('error', 'Please select an event first.');
                return;
            }

            console.log('Processing QR code:', qrData);
            showStatus('info', 'Processing QR code...');

            fetch('{{ route("scanner.scan") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    qr_data: qrData,
                    event_id: currentEventId
                })
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    showCheckinSuccess(data);
                    loadEventStats(); // Refresh stats
                } else {
                    showCheckinError(data);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showStatus('error', 'Network error. Please try again. Check console for details.');
            });
        }

        function showCheckinSuccess(data) {
            const resultContent = document.getElementById('resultContent');
            resultContent.innerHTML = `
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <svg class="h-5 w-5 text-green-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <h4 class="font-medium text-green-800">Check-in Successful!</h4>
                            <div class="mt-2 text-sm text-green-700">
                                <p><strong>Name:</strong> ${data.participant.name}</p>
                                <p><strong>Email:</strong> ${data.participant.email}</p>
                                ${data.participant.phone ? `<p><strong>Phone:</strong> ${data.participant.phone}</p>` : ''}
                                ${data.participant.company ? `<p><strong>Company:</strong> ${data.participant.company}</p>` : ''}
                                <p><strong>Check-in Time:</strong> ${new Date(data.checked_in_at).toLocaleString('id-ID', { timeZone: 'Asia/Jakarta', hour12: false })} WIB</p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            document.getElementById('checkinResults').classList.remove('hidden');
            showStatus('success', data.message);
        }

        function showCheckinError(data) {
            const resultContent = document.getElementById('resultContent');
            let content = `
                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <svg class="h-5 w-5 text-red-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <h4 class="font-medium text-red-800">Check-in Failed</h4>
                            <p class="mt-1 text-sm text-red-700">${data.error}</p>
            `;

            if (data.already_checked_in && data.participant) {
                content += `
                            <div class="mt-2 text-sm text-red-700">
                                <p><strong>Participant:</strong> ${data.participant.name}</p>
                                <p><strong>Previously checked in:</strong> ${new Date(data.checked_in_at).toLocaleString('id-ID', { timeZone: 'Asia/Jakarta', hour12: false })} WIB</p>
                            </div>
                `;
            }

            content += `
                        </div>
                    </div>
                </div>
            `;

            resultContent.innerHTML = content;
            document.getElementById('checkinResults').classList.remove('hidden');
            showStatus('error', data.error);
        }

        function showStatus(type, message) {
            const statusDiv = document.getElementById('scanStatus');
            const bgColor = type === 'success' ? 'bg-green-100 text-green-800' : 
                           type === 'error' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800';
            
            statusDiv.innerHTML = `
                <div class="${bgColor} px-4 py-2 rounded-lg">
                    ${message}
                </div>
            `;
            statusDiv.classList.remove('hidden');

            // Hide status after 3 seconds for success/info messages
            if (type !== 'error') {
                setTimeout(() => {
                    statusDiv.classList.add('hidden');
                }, 3000);
            }
        }

        function loadEventStats() {
            if (!currentEventId) return;

            fetch(`{{ route('scanner.stats') }}?event_id=${currentEventId}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('eventStats').innerHTML = `
                    <div class="grid grid-cols-3 gap-4">
                        <div class="text-center p-3 bg-blue-50 rounded-lg">
                            <p class="text-2xl font-bold text-blue-600">${data.total_participants}</p>
                            <p class="text-sm text-gray-600">Total Participants</p>
                        </div>
                        <div class="text-center p-3 bg-green-50 rounded-lg">
                            <p class="text-2xl font-bold text-green-600">${data.checked_in}</p>
                            <p class="text-sm text-gray-600">Checked In</p>
                        </div>
                        <div class="text-center p-3 bg-yellow-50 rounded-lg">
                            <p class="text-2xl font-bold text-yellow-600">${data.pending_checkin}</p>
                            <p class="text-sm text-gray-600">Pending</p>
                        </div>
                    </div>
                `;

                const recentCheckinsHtml = data.recent_checkins.map(checkin => `
                    <div class="flex justify-between items-center p-3 bg-gradient-to-r from-gray-50 to-gray-100 rounded-lg border border-gray-200">
                        <div class="flex-1">
                            <p class="font-semibold text-sm text-gray-900">${checkin.name}</p>
                            <p class="text-xs text-gray-600 mt-1">
                                <span class="inline-flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"></path>
                                    </svg>
                                    ${checkin.department}
                                </span>
                            </p>
                        </div>
                        <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2 py-1 rounded">${checkin.checked_in_at}</span>
                    </div>
                `).join('');

                document.getElementById('recentCheckins').innerHTML = recentCheckinsHtml || 
                    '<p class="text-gray-500 text-sm">No recent check-ins</p>';
            })
            .catch(error => {
                console.error('Failed to load stats:', error);
            });
        }

        // Refresh stats every 30 seconds
        setInterval(() => {
            if (currentEventId) {
                loadEventStats();
            }
        }, 30000);
    </script>
</body>
</html>
