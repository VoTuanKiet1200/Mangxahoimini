@extends('layouts.app')
<link rel="stylesheet" href="{{ asset('public/css/nhomct.css') }}">
<link rel="stylesheet" href="{{ asset('public/css/nhomchat.css') }}">
@section('title', $nhom->ten_nhom)

@section('full')
<div class="group-detail">
    <div class="group-container">

        <div class="group-left">
            <div class="group-info">
                <div class="group-header">
                    <h2>{{ $nhom->ten_nhom }}</h2>
                </div>
            </div>

            <div class="member-section">
                <div class="group-header1">
                    <h2>Thành viên nhóm ({{ $nhom->users->where('pivot.trang_thai', 'tham_gia')->count() }})</h2>
                    @php
                    $currentVaiTro = auth()->user()->nhom()->where('nhom_id', $nhom->id)->first()?->pivot->vai_tro;
                    @endphp
                    @if (in_array($currentVaiTro, ['chu_nhom', 'quan_tri_vien']))
                    <a href="{{ route('nhom.quanlynhom', $nhom->id) }}" class="btn-edit-group">
                        <i class="bi bi-gear-fill"></i>
                    </a>
                    @endif
                </div>

                <div class="member-grid">
                    @php
                    $thanhVienThamGia = $nhom->users
                    ->filter(fn($u) => $u->pivot->trang_thai === 'tham_gia')
                    ->sortBy('pivot.ngay_tham_gia');
                    @endphp

                    @forelse ($thanhVienThamGia as $user)
                    <div class="member-card">
                        <img src="{{ $user->anh_dai_dien 
                            ? asset('public/storage/' . $user->anh_dai_dien) 
                            : asset('public/uploads/default.png') }}" alt="Avatar">
                        <div class="name">{{ $user->name }}</div>
                        <div class="role">{{ ucfirst($user->pivot->vai_tro) }}</div>
                    </div>
                    @empty
                    <p class="no-member">Hiện nhóm chưa có thành viên nào tham gia.</p>
                    @endforelse
                </div>
            </div>
            <p class="ngtao"><strong>Người tạo:</strong> {{ $nhom->chuNhom->name ?? 'Không rõ' }}</p>
            @php
            $isMember = $nhom->users->contains(auth()->id());
            $isOwner = $nhom->nguoi_tao_id === auth()->id();
            @endphp
            @if ($isMember && !$isOwner)
            <form class="leave-group-form" action="{{ route('nhom.leave', $nhom->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="footernhom">
                    <h5>Rời nhóm</h5>
                    <button type="submit" class="btn-roinhom" onclick="return confirm('Bạn có chắc chắn muốn rời khỏi nhóm này không?')">
                        <i class="bi bi-door-closed"></i>
                    </button>
                </div>
            </form>
            @endif
        </div>

        <div class="group-center">


            <meta name="csrf-token" content="{{ csrf_token() }}">

            <div class="chat-container">
                <div id="messages" class="chat-box"></div>

                <form id="messageForm" enctype="multipart/form-data" method="POST" action="javascript:void(0);">
                    <div id="imagePreviewContainer">
                        <img id="previewImage" src="" alt="Preview">
                        <button type="button" id="removeImageBtnnhom"><i class="bi bi-x-circle-fill"></i></button>
                    </div>

                    @csrf
                    <input type="text" id="messageInput" placeholder="Nhập tin nhắn..." name="noi_dung">
                    <input type="file" id="imageInput" name="anh" accept="image/*" style="display:none;">
                    <label for="imageInput" class="image-icon">
                        <i class="bi bi-image"></i>
                    </label>
                    <button type="submit">Gửi</button>
                </form>
            </div>


            <div id="chatBox" data-room-id="{{ $nhom->id }}"></div>
        </div>


    </div>
</div>



<script>
    const chatBoxEl = document.getElementById('chatBox');
    const roomId = Number(chatBoxEl?.dataset?.roomId || 0);
    const getMessagesUrl = "{{ route('nhom.getMessages', ':id') }}".replace(':id', roomId);
    const sendMessageUrl = "{{ route('nhom.sendMessage', ':id') }}".replace(':id', roomId);
    const me = Number(document.querySelector('meta[name="auth-id"]')?.content || 0);

    function findStrongContainsImg(root) {
        const list = Array.from(root.querySelectorAll('strong'));
        return list.find(s => s.querySelector('img')) || null;
    }

    function normalizeOneMsg(msgEl) {
        if (!msgEl) return;
        if (msgEl.querySelector('.sender-info')) return;
        const strong = findStrongContainsImg(msgEl) || msgEl.querySelector('strong');
        const img = msgEl.querySelector('img.avatar, img[alt="Avatar"], img.avatarmess');
        if (!strong || !img) return;
        const wrap = document.createElement('div');
        wrap.className = 'sender-info';
        if (strong.contains(img)) strong.removeChild(img);
        img.classList.add('avatarmess');
        strong.classList.add('sender-name');
        wrap.appendChild(img);
        wrap.appendChild(strong);
        msgEl.insertBefore(wrap, msgEl.firstChild);
    }


    function appendGroupHtml(html) {
        const tpl = document.createElement('template');
        tpl.innerHTML = (html || '').trim();
        let msgEl = tpl.content.querySelector('.msg');
        if (!msgEl) {
            msgEl = document.createElement('div');
            msgEl.className = 'msg';
            while (tpl.content.firstChild) {
                msgEl.appendChild(tpl.content.firstChild);
            }
            box.appendChild(msgEl);
        } else {
            box.appendChild(tpl.content);
        }


        const lastMsg = msgEl.classList.contains('msg') ?
            msgEl :
            box.querySelector('.msg:last-child');

        if (!lastMsg) return;

        if (lastMsg.querySelector('.sender-info')) {
            lastMsg.querySelectorAll('img.avatar').forEach(img => img.classList.add('avatarmess'));
            lastMsg.querySelectorAll('.sender-info strong').forEach(s => s.classList.add('sender-name'));
            box.scrollTop = box.scrollHeight;
            return;
        }

        const strong =
            Array.from(lastMsg.querySelectorAll('strong')).find(s => s.querySelector('img')) ||
            lastMsg.querySelector('strong');

        const img = lastMsg.querySelector('img.avatar, img[alt="Avatar"], img.avatarmess');

        if (strong && img) {
            if (strong.contains(img)) strong.removeChild(img);
            const wrap = document.createElement('div');
            wrap.className = 'sender-info';
            img.classList.add('avatarmess');
            strong.classList.add('sender-name');
            wrap.appendChild(img);
            wrap.appendChild(strong);
            lastMsg.insertBefore(wrap, lastMsg.firstChild);
        }

        box.scrollTop = box.scrollHeight;
    }







    function appendMsgFromJson(msg) {
        const box = document.getElementById('messages');
        const div = document.createElement('div');
        div.className = 'msg';
        div.dataset.msgId = msg.id;

        let html = '';
        html += '<div class="sender-info" >';

        if (msg.nguoi_gui?.avatar) {
            html += `<img 
            src="${msg.nguoi_gui.avatar}" 
            class="avatarmess" 
            alt="Avatar"
            style=" width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 5px;
            object-fit: cover;"
        >`;

        }
        html += `<strong class="sender-name">${msg.nguoi_gui?.name || 'Ẩn danh'}</strong>`;



        html += '</div>';
        if (msg.noi_dung) html += msg.noi_dung;
        if (msg.anh) html += `<br><img src="{{ asset('public/storage') }}/${msg.anh}" class="chat-img" alt="Ảnh tin nhắn">`;
        if (msg.co_the_xoa) html += ` <button class="btnxoa" data-id="${msg.id}"><i class="bi bi-trash-fill"></i></button>`;

        div.innerHTML = html;
        box.appendChild(div);
        box.scrollTop = box.scrollHeight;
    }


    function loadMessages() {
        fetch(getMessagesUrl)
            .then(r => r.json())
            .then(arr => {
                const box = document.getElementById('messages');
                box.innerHTML = '';
                arr.forEach(appendMsgFromJson);
            });

    }

    document.getElementById('messageForm').addEventListener('submit', e => {
        e.preventDefault();
        const fd = new FormData(e.target);
        fetch(sendMessageUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: fd
            })
            .then(r => r.json())
            .then(d => {
                e.target.reset();
                if (d?.msg) appendMsgFromJson(d.msg);
            });

    });

    document.addEventListener('click', (e) => {
        const btn = e.target.closest('.btnxoa');
        if (!btn) return;
        const msgId = btn.dataset.id;
        if (!confirm('Xoá tin nhắn?')) return;
        fetch(`{{ url('/nhom/tin-nhan/xoa') }}/${msgId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(r => r.json())
            .then(d => {
                if (d.success) document.querySelector(`.msg[data-msg-id="${msgId}"]`)?.remove();
            });
    });

    (function realtime() {
        const EchoC = window.EchoClient || window.Echo;
        if (!EchoC || !roomId) return;

        EchoC.private('group.' + roomId)
            .subscribed(() => console.log('SUB group.' + roomId))
            .error(err => console.error('GROUP SUB ERR', err))
            .listen('.GroupMessageCreated', (e) => {
                if (!e?.html) return;
                if (Number(e.from_id) === Number(me)) return;
                appendMsgHtml(e.html);
            })

            .listen('.GroupMessageDeleted', (e) => {
                const id = e?.msg_id;
                if (!id) return;
                document.querySelectorAll(`.msg[data-msg-id="${id}"]`).forEach(el => el.remove());
            });
    })();

    loadMessages();
</script>


<script>
    const imageInput = document.getElementById('imageInput');
    const previewImage = document.getElementById('previewImage');
    const removeImageBtnnhom = document.getElementById('removeImageBtnnhom');

    imageInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = e => {
                previewImage.src = e.target.result;
                previewImage.style.display = 'block';
                removeImageBtnnhom.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });

    removeImageBtnnhom.addEventListener('click', function() {
        imageInput.value = '';
        previewImage.src = '';
        previewImage.style.display = 'none';
        removeImageBtnnhom.style.display = 'none';
    });
</script>


@endsection