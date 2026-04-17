<x-layouts::app :title="'Scan Tickets'">

<div class="max-w-xl mx-auto px-4 py-6 space-y-6">

    <!-- HEADER -->
    <div>
        <h1 class="text-2xl font-bold">Scan Tickets</h1>
        <p class="text-sm text-gray-500">{{ $event->title }}</p>
    </div>

    <!-- SCANNER -->
    <div class="bg-white border rounded-2xl p-4 shadow-sm">
        <div id="reader" class="w-full rounded-xl overflow-hidden"></div>
    </div>

    <!-- RESULT -->
    <div id="resultBox"
         class="hidden text-center text-lg font-semibold p-4 rounded-xl border">
    </div>

    <!-- MANUAL INPUT -->
    <div class="bg-white border rounded-2xl p-4 shadow-sm space-y-3">

        <p class="text-sm text-gray-500">Enter ticket code manually</p>

        <input type="text"
               id="manualCode"
               placeholder="Enter ticket code"
               class="w-full border rounded-xl px-4 py-2 focus:outline-none focus:ring focus:ring-black/10">

        <button onclick="submitManualCode()"
                class="w-full bg-black text-white py-2 rounded-xl hover:opacity-90">
            Verify Code
        </button>
    </div>

</div>

<!-- QR LIB -->
<script src="https://unpkg.com/html5-qrcode"></script>

<script>
    const verifyUrl = "{{ route('events.verify', [$current_team, $event]) }}";
    const resultBox = document.getElementById('resultBox');

    // =========================
    // UI RESULT HANDLER
    // =========================
    function showResult(message, type) {
        resultBox.classList.remove('hidden');

        let color = 'bg-red-50 text-red-700 border-red-200';

        if (type === 'success') {
            color = 'bg-green-50 text-green-700 border-green-200';
        } 
        else if (type === 'warning') {
            color = 'bg-yellow-50 text-yellow-700 border-yellow-200';
        }

        resultBox.className = `text-center text-lg font-semibold p-4 rounded-xl border ${color}`;
        resultBox.innerText = message;
    }

    // =========================
    // VERIFY FUNCTION
    // =========================
    async function verify(code) {
        try {
            code = code.toString().trim().replace(/\s+/g, '');

            const res = await fetch(verifyUrl, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ code })
            });

            const data = await res.json();

            if (data.status === 'approved') {
                showResult("✅ Valid Ticket", "success");
            } 
            else if (data.status === 'used') {
                showResult("⚠️ Ticket Already Used", "warning");
            } 
            else {
                showResult("❌ Invalid Ticket", "error");
            }

        } catch (err) {
            console.error(err);
            showResult("❌ Network Error", "error");
        }
    }

    // =========================
    // QR SCANNER LOCK (IMPORTANT)
    // =========================
    let scanningLock = false;

    function onScanSuccess(decodedText) {
        if (scanningLock) return;

        scanningLock = true;

        verify(decodedText);

        setTimeout(() => {
            scanningLock = false;
        }, 2000);
    }

    // =========================
    // START CAMERA
    // =========================
    const html5QrCode = new Html5Qrcode("reader");

    html5QrCode.start(
        { facingMode: "environment" },
        {
            fps: 10,
            qrbox: 250
        },
        onScanSuccess
    );

    // =========================
    // MANUAL INPUT
    // =========================
    function submitManualCode() {
        const code = document.getElementById('manualCode').value.trim();

        if (!code) {
            showResult("Enter a ticket code", "error");
            return;
        }

        verify(code);
    }
</script>

</x-layouts::app>