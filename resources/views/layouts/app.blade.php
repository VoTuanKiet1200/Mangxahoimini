<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MetaMini</title>
    <link rel="icon" type="image/png" href="{{ asset('public/uploads/icons/metamini.png?v=3') }}">
    <link rel="stylesheet" href="{{ asset('public/css/index.css') }}">
    <link rel="stylesheet" href="{{ asset('public/css/story.css') }}">
    <link rel="stylesheet" href="{{ asset('public/css/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('public/css/goidien.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="auth-id" content="{{ Auth::id() }}">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    @stack('styles')
</head>


<body>


    @include('layouts.navbar')

    @yield('full')

    <div class="container">
        @if (Route::currentRouteName() == 'trangchu' && !Request::is('admin*'))
        @include('layouts.sidebar-left')
        @endif

        <main class="feed1">
            @yield('content')
        </main>

        @if (Route::currentRouteName() == 'trangchu' && !Request::is('admin*'))
        @include('layouts.sidebar-right')
        @endif
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });
    </script>
    <script src="{{ asset('public/js/sangtoi.js') }}"></script>
    <script src="{{ asset('public/js/sidebar.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/pusher-js@8.4.0/dist/web/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1/dist/echo.iife.js"></script>
    <script>
        (function() {
            if (window.__echoInited) return;
            window.__echoInited = true;


            const meMeta = document.querySelector('meta[name="auth-id"]');
            window.__ME__ = meMeta ? Number(meMeta.content) : 0;

            const REVERB = {
                key: @json(env('VITE_REVERB_APP_KEY')),
                host: @json(env('VITE_REVERB_HOST', '127.0.0.1')),
                port: @json((int) env('VITE_REVERB_PORT', 8080)),
                scheme: @json(env('VITE_REVERB_SCHEME', 'http')),
                auth: @json(url('broadcasting/auth')),
            };

            try {
                window.EchoClient?.connector?.disconnect();
            } catch (e) {}

            window.EchoClient = new window.Echo({
                broadcaster: 'reverb',
                key: REVERB.key,
                wsHost: REVERB.host,
                wsPort: REVERB.port,
                wssPort: REVERB.port,
                forceTLS: (REVERB.scheme === 'https'),
                enabledTransports: ['ws', 'wss'],
                authEndpoint: REVERB.auth,
                auth: {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'X-Requested-With': 'XMLHttpRequest',
                    }
                }
            });


            if (window.__ME__) {
                const channel = (window.EchoClient || window.Echo).private('chat.' + window.__ME__);

                channel
                    .subscribed(() => console.log('[SUB] chat.' + window.__ME__))
                    .error(err => console.error('[SUB ERR] chat.' + window.__ME__, err))

                    .listen('.MessageCreated', (e) => {
                        const p = e?.payload || {};
                        if (!p.from_id || !p.html) return;

                        const box = document.querySelector(`.chat-box[data-id="${p.from_id}"]`);
                        if (box) {
                            const list = box.querySelector('#chatMessages');
                            if (list) {
                                list.insertAdjacentHTML('beforeend', p.html);
                                list.scrollTop = list.scrollHeight;
                            }
                        } else {
                            const item = document.querySelector(`.friend-item[data-friend-id="${p.from_id}"]`);
                            if (item && !item.querySelector('.chat-bell')) {
                                const bell = document.createElement('i');
                                bell.className = 'bi bi-bell-fill chat-bell';
                                item.appendChild(bell);
                            }
                        }
                        if (window.duaBanLenDau) window.duaBanLenDau(p.from_id);
                    })

                    .listen('.MessageDeleted', (e) => {
                        const id = e?.msg_id;
                        const fromId = e?.from_id;
                        const friendId = e?.friend_id;
                        if (!id) return;

                        document.querySelectorAll(`.msg[data-msg-id="${id}"]`).forEach(el => el.remove());

                        if (typeof window.duaBanLenDau === 'function') {
                            const other = (fromId === window.__ME__) ? friendId : fromId;
                            window.duaBanLenDau(other);
                        }
                    });
            }
        })();


        (function subscribeGroupIfAny() {
            const roomId = Number(document.getElementById('chatBox')?.dataset?.roomId || 0);
            if (!roomId) return;

            const grp = (window.EchoClient || window.Echo).private('group.' + roomId);

            const box = document.getElementById('messages');
            if (!box) return;

            function appendGroupHtml(html) {

                box.insertAdjacentHTML('beforeend', html);
                const lastMsg = box.lastElementChild;
                if (lastMsg) {
                    lastMsg.querySelectorAll('img').forEach(img => {
                        if (img.classList.contains('avatar')) img.classList.add('avatarmess');

                    });
                }

                box.scrollTop = box.scrollHeight;
            }

            grp
                .subscribed(() => console.log('[SUB] group.' + roomId))
                .error(err => console.error('[SUB ERR] group.' + roomId, err))

                .listen('.GroupMessageCreated', (e) => {
                    if (!e?.html) return;


                    if (Number(e.from_id) === Number(window.__ME__)) return;

                    appendGroupHtml(e.html);
                })

                .listen('.GroupMessageDeleted', (e) => {
                    const id = e?.msg_id;
                    if (!id) return;
                    box.querySelectorAll(`.msg[data-msg-id="${id}"]`).forEach(el => el.remove());
                });
        })();
    </script>



    <div id="callWindow" class="call-window hidden">
        <div class="containercall">
            <div class="call-header">
                <img id="callAvatar" class="call-avatar" src="public/uploads/default.png" alt="Avatar">
                <div class="call-text">
                    <div id="callName" class="call-name">Đang gọi...</div>
                    <div id="callStatus" class="call-status">Đang chờ...</div>
                </div>
                <div class="cam">
                    <span class="cam1">
                        <i class="bi bi-discord"></i>
                    </span>
                </div>
            </div>

            <video id="remoteVideo" autoplay playsinline></video>
            <video id="localVideo" autoplay playsinline muted></video>


            <audio id="remoteAudio" autoplay controls style="margin-top:8px; display: none;"></audio>
            <div id="callTimer" class="call-timer" style=" margin-top: 10px;font-size: 14px;color: #000000ff;font-weight: bold;">00:00</div>

            <div class="mic-test">
                <div class="mic-bar-bg">
                    <div id="micLevel" class="mic-bar-fill"></div>
                </div>
                <span id="micText">Mic: 0%</span>
            </div>

            <div class="call-actions">
                <button id="answerCall" class="btn-accept-call">
                    <i class="bi bi-telephone-fill"></i>
                </button>
                <button id="toggleSound" class="btn-toggle-sound">
                    <i class="bi bi-mic-mute-fill"></i>
                </button>
                <button id="endCall" class="btn-end-call">
                    <i class="bi bi-telephone-x-fill"></i>
                </button>
            </div>
        </div>
    </div>

    <div id="app-user"
        data-id="{{ optional(auth()->user())->id }}"
        data-name="{{ optional(auth()->user())->name }}"
        data-avatar="{{ optional(auth()->user())->avatar_url }}">
    </div>
    <script>
        (function() {
            const el = document.getElementById('app-user');
            if (!el) return;

            window.__ME__ = Number(el.dataset.id || 0);
            window.__ME_NAME__ = el.dataset.name || null;
            window.__ME_AVATAR__ = el.dataset.avatar || null;
        })();
    </script>




    <script src="https://unpkg.com/simple-peer@latest/simplepeer.min.js"></script>

    <script>
        const callWindow = document.getElementById('callWindow');
        const localVideo = document.getElementById('localVideo');
        const remoteVideo = document.getElementById('remoteVideo');
        const remoteAudio = document.getElementById('remoteAudio');
        const answerCall = document.getElementById('answerCall');
        const endCall = document.getElementById('endCall');
        const toggleSound = document.getElementById('toggleSound');
        const callNameEl = document.getElementById('callName');
        const callStatusEl = document.getElementById('callStatus');
        const callAvatarEl = document.getElementById('callAvatar');
        let peer = null;
        let ringingTimeoutId = null;
        let localStream = null;
        let currentFriendId = null;
        let isMuted = false;
        let currentFriendName = null;
        let currentFriendAvatar = null;
        let pendingSignals = [];
        let callConnected = false;
        let incomingRinging = false;
        let micAudioCtx = null;
        let micAnalyser = null;
        let micAnimId = null;

        function startMicMeter(stream) {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) {
                console.warn("Browser không hỗ trợ Web Audio → không test mic được.");
                return;
            }
            stopMicMeter();
            micAudioCtx = new AudioCtx();
            const source = micAudioCtx.createMediaStreamSource(stream);
            micAnalyser = micAudioCtx.createAnalyser();
            micAnalyser.fftSize = 256;
            source.connect(micAnalyser);

            const data = new Uint8Array(micAnalyser.frequencyBinCount);
            const bar = document.getElementById("micLevel");
            const text = document.getElementById("micText");

            function tick() {
                if (!micAnalyser) return;
                micAnalyser.getByteTimeDomainData(data);
                let sum = 0;
                for (let i = 0; i < data.length; i++) {
                    const v = (data[i] - 128) / 128;
                    sum += v * v;
                }
                const rms = Math.sqrt(sum / data.length);
                let level = Math.round(rms * 200);
                if (level > 100) level = 100;
                if (level < 0) level = 0;

                if (bar) bar.style.width = level + "%";
                if (text) text.textContent = "Mic: " + level + "%";

                micAnimId = requestAnimationFrame(tick);
            }
            tick();
        }

        function stopMicMeter() {
            if (micAnimId) {
                cancelAnimationFrame(micAnimId);
                micAnimId = null;
            }
            if (micAudioCtx) {
                micAudioCtx.close();
                micAudioCtx = null;
            }
            micAnalyser = null;

            const bar = document.getElementById("micLevel");
            const text = document.getElementById("micText");
            if (bar) bar.style.width = "0%";
            if (text) text.textContent = "Mic: 0%";
        }

        function showCallWindow() {
            if (callStatusEl) callStatusEl.textContent = 'Đang gọi...';
            callWindow.classList.remove('hidden');
        }

        function hideCallWindow() {
            callWindow.classList.add('hidden');
        }

        function cleanupCall() {
            console.log('cleanupCall');
            stopCallTimer();
            if (peer) {
                try {
                    peer.destroy();
                } catch {}
                peer = null;
            }
            if (localStream) {
                try {
                    localStream.getTracks().forEach(t => t.stop());
                } catch {}
                localStream = null;
            }
            stopMicMeter();
            localVideo.srcObject = null;
            remoteVideo.srcObject = null;
            if (remoteAudio) remoteAudio.srcObject = null;
            pendingSignals = [];
            answerCall.style.display = 'none';
            currentFriendName = null;
            currentFriendAvatar = null;
            if (callNameEl) callNameEl.textContent = 'Đã kết thúc cuộc gọi';
            if (callStatusEl) callStatusEl.textContent = '';
            hideCallWindow();
        }


        toggleSound.addEventListener('click', () => {
            isMuted = !isMuted;
            if (remoteAudio) remoteAudio.muted = isMuted;
            if (remoteVideo) remoteVideo.muted = isMuted;
            toggleSound.innerHTML = isMuted ? '<i class="bi bi-mic-fill"></i>' : '<i class="bi bi-mic-mute-fill"></i>';
        });


        function attachRemoteStream(stream, label) {
            const hasVideo = stream.getVideoTracks().length > 0;
            const hasAudio = stream.getAudioTracks().length > 0;

            console.log(` [${label}] remote stream=${stream.id} video=${hasVideo} audio=${hasAudio}`);

            if (hasVideo) {
                remoteVideo.srcObject = stream;
                remoteVideo.muted = isMuted;
                remoteVideo.volume = 1;
                remoteVideo.style.display = 'block';
                remoteVideo.play().then(() => {
                    console.log(` remoteVideo play OK [${label}]`);
                }).catch(err => console.error(`remoteVideo play error [${label}]`, err));
            } else {
                remoteVideo.srcObject = null;
                remoteVideo.style.display = 'block';
            }

            if (hasAudio) {
                remoteAudio.srcObject = stream;
                remoteAudio.muted = isMuted;
                remoteAudio.volume = 1;
                remoteAudio.play().then(() => {
                    console.log(` remoteAudio play OK [${label}]`);
                }).catch(err => console.error(`remoteAudio play error [${label}]`, err));

                const tracks = remoteAudio.srcObject.getAudioTracks();
                console.log(' remoteAudio tracks:', tracks.map(t => ({
                    id: t.id,
                    enabled: t.enabled,
                    muted: t.muted,
                    state: t.readyState
                })));
            }
        }


        async function getUserMediaSafe(constraints, context) {
            try {
                console.log(' getUserMedia start [' + context + ']', constraints);
                const stream = await navigator.mediaDevices.getUserMedia(constraints);
                console.log(' getUserMedia OK [' + context + ']');
                return stream;
            } catch (err) {
                console.error(' getUserMedia FAILED [' + context + ']:', err);
                if (err.name === 'NotAllowedError' || err.name === 'SecurityError') {
                    alert(
                        'Trình duyệt đang CHẶN quyền micro/camera.\n' +
                        'Bấm vào icon ổ khóa trên thanh địa chỉ → cho phép Microphone, rồi F5 lại.'
                    );
                } else if (err.name === 'NotFoundError') {
                    alert('Không tìm thấy thiết bị micro/camera. Kiểm tra lại thiết bị.');
                } else {
                    alert('Không lấy được micro/camera: ' + err.name);
                }
                return null;
            }
        }


        async function createPeer(initiator, label, wantsVideo) {
            console.log(' createPeer initiator =', initiator, 'label =', label, 'video =', wantsVideo);

            if (peer) {
                try {
                    peer.destroy();
                } catch {}
                peer = null;
            }
            if (localStream) {
                try {
                    localStream.getTracks().forEach(t => t.stop());
                } catch {}
                localStream = null;
            }

            const audioConfig = {
                echoCancellation: false,
                noiseSuppression: false,
                autoGainControl: false
            };

            const constraints = wantsVideo ? {
                video: true,
                audio: audioConfig
            } : {
                video: false,
                audio: audioConfig
            };

            localStream = await getUserMediaSafe(constraints, initiator ? 'caller' : 'callee');
            if (!localStream) return null;

            startMicMeter(localStream);

            if (wantsVideo) {
                localVideo.srcObject = localStream;
                localVideo.style.display = 'block';
            } else {
                localVideo.srcObject = null;
                localVideo.style.display = 'block';
            }

            peer = new SimplePeer({
                initiator: initiator,
                trickle: true,
                stream: localStream
            });

            peer.on('signal', data => {
                console.log(' simple-peer signal [' + label + ']:', data);
                sendSignal('webrtcSignal', data);
            });

            peer.on('stream', stream => {
                attachRemoteStream(stream, label);
            });

            peer.on('connect', () => {
                console.log(' simple-peer CONNECTED [' + label + ']');
                callConnected = true;
                incomingRinging = false;
                if (callStatusEl) callStatusEl.textContent = 'Đang trò chuyện';
                startCallTimer();
                stopRingingTimeout();

            });

            peer.on('error', err => {
                console.error(' simple-peer error [' + label + ']:', err);


                try {
                    sendSignal('hangup', {
                        reason: 'loi'
                    });
                } catch (e) {}

                cleanupCall();
            });


            peer.on('close', () => {
                console.log(' simple-peer closed [' + label + ']');
            });

            return peer;
        }

        function sanitizeSignal(sig) {
            if (!sig) return sig;
            if ((sig.type === 'offer' || sig.type === 'answer') && typeof sig.sdp === 'string') {
                const lines = sig.sdp.split(/\r\n|\n|\r/);
                const cleanedLines = lines.filter(line => {
                    if (!line) return false;

                    const trimmed = line.trim().toLowerCase();


                    if (trimmed.startsWith('a=max-message-size:')) return false;
                    if (trimmed.startsWith('a=sctp-port:')) return false;

                    return true;
                });

                const cleanedSdp = cleanedLines.join('\r\n') + '\r\n';
                console.log(' SDP cleaned in signal:\n' + cleanedSdp);

                return {
                    ...sig,
                    sdp: cleanedSdp
                };
            }


            return sig;
        }


        function sendSignal(type, data) {
            fetch("{{ url('call/signal') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({
                    to: currentFriendId,
                    type,
                    data
                })
            });
        }

        function getFriendInfo(friendId) {
            const item = document.querySelector(
                `.friend-item[data-friend-id="${friendId}"]`
            );

            if (!item) {
                return {
                    name: 'Người dùng #' + friendId,
                    avatar: 'public/uploads/default.png',
                };
            }

            return {
                name: item.dataset.friendName || ('Người dùng #' + friendId),
                avatar: item.dataset.friendAvatar || 'public/uploads/default.png',
            };
        }


        function getFriendInfoById(userId) {
            const item = document.querySelector(`.friend-item[data-friend-id="${userId}"]`);
            if (!item) {
                return {
                    id: userId,
                    name: 'Người dùng #' + userId,

                };
            }

            return {
                id: userId,
                name: item.dataset.friendName || ('Người dùng #' + userId),
                avatar: item.dataset.friendAvatar || 'public/uploads/default.png',
            };
        }


        async function startCall(friendId, isVideo = false, friendName = null, friendAvatar = null) {
            currentFriendId = friendId;


            const info = getFriendInfoById(friendId);

            currentFriendName = friendName || info.name;
            currentFriendAvatar = friendAvatar || info.avatar;

            if (callNameEl) callNameEl.textContent = currentFriendName;
            if (callStatusEl) callStatusEl.textContent = 'Đang gọi...';
            if (callAvatarEl) callAvatarEl.src = currentFriendAvatar;

            console.log(' START CALL to', friendId, 'video =', isVideo, '→', currentFriendName);

            showCallWindow();
            callConnected = false;
            incomingRinging = false;
            answerCall.style.display = 'none';
            startRingingTimeout(30000);

            sendSignal('incomingCall', {
                isVideo,
                fromName: window.__ME_NAME__ || null,
                fromAvatar: window.__ME_AVATAR__ || null
            });

            await createPeer(true, 'caller', isVideo);
        }




        const callChannel = (window.EchoClient || window.Echo).private('call.' + window.__ME__);

        callChannel.listen('.CallSignal', async (e) => {
            const {
                from,
                type,
                data
            } = e;
            console.log('[CallSignal]', type, 'from', from, data);
            if (from === window.__ME__) return;

            if (type === 'hangup') {
                console.log('>> NHẬN HANGUP, cleanupCall()');
                callConnected = false;
                incomingRinging = false;
                cleanupCall();
                stopRingingTimeout();
                return;
            }

            if (type === 'incomingCall') {
                incomingRinging = true;
                callConnected = false;
                currentFriendId = from;
                window.__incomingIsVideo = !!(data && data.isVideo);


                const info = getFriendInfoById(from);


                currentFriendName = (data && data.fromName) ? data.fromName : info.name;
                currentFriendAvatar = (data && data.fromAvatar) ? data.fromAvatar : info.avatar;

                if (callNameEl) callNameEl.textContent = currentFriendName;
                if (callStatusEl) callStatusEl.textContent = 'Đang gọi đến...';
                if (callAvatarEl) callAvatarEl.src = currentFriendAvatar;

                showCallWindow();
                answerCall.style.display = 'inline-block';
                return;
            }



            if (type === 'webrtcSignal') {
                const safeSig = sanitizeSignal(data);

                if (peer) {
                    console.log(' simple-peer.signal() ngay', safeSig);
                    peer.signal(safeSig);
                } else {
                    console.log('⏸ lưu pendingSignals', safeSig);
                    pendingSignals.push(safeSig);
                }
            }
        });


        answerCall.onclick = async () => {
            console.log('TRẢ LỜI CUỘC GỌI từ:', currentFriendId);

            if (callStatusEl) callStatusEl.textContent = 'Đang gọi...';

            showCallWindow();
            answerCall.style.display = 'none';

            const wantsVideo = !!window.__incomingIsVideo;
            await createPeer(false, 'callee', wantsVideo);
            if (!peer) return;


            pendingSignals.forEach(sig => {
                const safeSig = sanitizeSignal(sig);
                console.log('replay pending signal → simple-peer.signal()', safeSig);
                peer.signal(safeSig);
            });
            pendingSignals = [];

        };


        endCall.onclick = () => {
            console.log('KẾT THÚC CUỘC GỌI');


            if (incomingRinging && !callConnected) {
                sendSignal('hangup', {
                    reason: 'tu_choi'
                });
            } else {

                sendSignal('hangup', {
                    reason: 'binh_thuong'
                });
            }

            cleanupCall();
        };



        window.startCall = startCall;


        let callTimerInterval = null;
        let callTimerSeconds = 0;

        function startCallTimer() {
            stopCallTimer();
            callTimerSeconds = 0;
            const timerEl = document.getElementById("callTimer");

            callTimerInterval = setInterval(() => {
                callTimerSeconds++;
                const m = String(Math.floor(callTimerSeconds / 60)).padStart(2, '0');
                const s = String(callTimerSeconds % 60).padStart(2, '0');
                timerEl.textContent = `${m}:${s}`;
            }, 1000);
        }

        function stopCallTimer() {
            if (callTimerInterval) clearInterval(callTimerInterval);
            callTimerInterval = null;
            callTimerSeconds = 0;

            const timerEl = document.getElementById("callTimer");
            if (timerEl) timerEl.textContent = "00:00";
        }

        function startRingingTimeout(ms = 30000) {
            stopRingingTimeout();
            ringingTimeoutId = setTimeout(() => {
                // nếu chưa connect => xem như không bắt máy
                const notConnected = !peer || !peer.connected;
                if (notConnected) {
                    if (callStatusEl) callStatusEl.textContent = 'Không có phản hồi';
                    sendSignal('hangup', {
                        reason: 'khong_nghe'
                    });
                    cleanupCall();
                    alert('Cuộc gọi không được trả lời (timeout).');
                }
            }, ms);
        }

        function stopRingingTimeout() {
            if (ringingTimeoutId) clearTimeout(ringingTimeoutId);
            ringingTimeoutId = null;
        }
    </script>




</body>

</html>