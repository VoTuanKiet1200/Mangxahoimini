 @extends('user.dashboard')

 @section('title', 'Dashboard cá nhân')
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
 @section('main')

 <div class="dashboard-main">
     <div class="dashboard-header">
         <div class="user-info">
             <img
                 src="{{ $user->anh_dai_dien ? asset('public/storage/' . $user->anh_dai_dien) : asset('public/uploads/default.png') }}"
                 alt="Avatar"
                 class="user-avatar">
             <div>
                 <div class="user-name">
                     Xin chào, {{ $user->name }}
                 </div>
                 <div class="user-meta">
                     {{ $friendCount ?? 0 }} bạn bè · {{ $groupCount ?? 0 }} nhóm ·
                     {{ $orderCount ?? 0 }} đơn hàng
                 </div>
             </div>
         </div>

         <div class="dashboard-actions">
             <a href="{{route('trangchu')}}" class="btn-soft btn-soft-primary">
                 + Đăng bài mới
             </a>
             <a href="{{ route('donhang.daMua') }}"" class=" btn-soft">
                 Đơn hàng của tôi
             </a>
             <a href="{{ route('giohang.index')}}" class="btn-soft">
                 Giỏ hàng ({{ $cartCount ?? 0 }})
             </a>
         </div>
     </div>

     <div class="dashboard-grid">
         <div>
             <div class="stat-grid">
                 <div class="stat-card" data-aos="zoom-in">
                     <div class="stat-icon user"><i class="bi bi-people-fill"></i></div>
                     <div class="stat-label">Bạn bè</div>
                     <div class="stat-value">
                         <span class="counter" data-target="{{ $friendCount ?? 0 }}">0</span>
                         <span class="stat-chip">Mạng xã hội</span>
                     </div>
                 </div>

                 <div class="stat-card" data-aos="zoom-in">
                     <div class="stat-icon cart"><i class="bi bi-cart4"></i></div>
                     <div class="stat-label">Đơn hàng</div>
                     <div class="stat-value">
                         <span class="counter" data-target="{{ $orderCount ?? 0 }}">0</span>
                         @if(($pendingOrdersCount ?? 0) > 0)
                         <span class="stat-chip">Chờ xác nhận: {{ $pendingOrdersCount }}</span>
                         @endif
                     </div>
                 </div>

                 <div class="stat-card" data-aos="zoom-in">
                     <div class="stat-icon amber"><i class="bi bi-bell-fill"></i></div>
                     <div class="stat-label">Thông báo chưa đọc</div>
                     <div class="stat-value">
                         <span class="counter" data-target="{{ $unreadNotificationsCount ?? 0 }}">0</span>
                         <span class="stat-chip">Thông báo</span>
                     </div>
                 </div>

                 <div class="stat-card" data-aos="zoom-in">
                     <div class="stat-icon pink"><i class="bi bi-chat-dots-fill"></i></div>
                     <div class="stat-label">Tin nhắn chưa đọc</div>
                     <div class="stat-value">
                         <span class="counter" data-target="{{ $unreadMessagesCount ?? 0 }}">0</span>
                         <span class="stat-chip">Chat</span>
                     </div>
                 </div>
             </div>

             <div class="card" style="margin-bottom: 18px;" data-aos="zoom-in">
                 <div class="card-header">
                     <div>
                         <div class="card-title">Đơn hàng gần đây</div>
                         <div class="card-subtitle">Theo dõi trạng thái mua sắm của bạn</div>
                     </div>
                     <a href="{{ route('donhang.daMua') }}" class="chip-muted">Xem tất cả</a>
                 </div>

                 <div class="divider"></div>

                 @if(isset($recentOrders) && $recentOrders->count())
                 <table class="mini-table">
                     <thead>
                         <tr>
                             <th>Mã đơn</th>
                             <th>Ngày đặt</th>
                             <th class="text-right">Tổng tiền</th>
                             <th>Trạng thái</th>
                         </tr>
                     </thead>
                     <tbody>
                         @foreach($recentOrders as $order)
                         <tr>
                             <td>#{{ $order->id }}</td>
                             <td>{{ \Carbon\Carbon::parse($order->ngay_dat)->format('d/m/Y H:i') }}</td>
                             <td class="text-right">
                                 {{ number_format($order->tong_tien, 0, ',', '.') }}₫
                             </td>
                             <td>
                                 @php
                                 $statusClass = match($order->trang_thai) {
                                 'cho_xac_nhan' => 'pending',
                                 'dang_giao' => 'shipping',
                                 'hoan_thanh' => 'done',
                                 'huy' => 'cancel',
                                 default => 'pending',
                                 };
                                 @endphp
                                 <span class="status-pill {{ $statusClass }}">
                                     @switch($order->trang_thai)
                                     @case('cho_xac_nhan')
                                     Chờ xác nhận
                                     @break
                                     @case('dang_giao')
                                     Đang giao
                                     @break
                                     @case('hoan_thanh')
                                     Hoàn thành
                                     @break
                                     @case('huy')
                                     Đã hủy
                                     @break
                                     @default
                                     Không rõ
                                     @endswitch
                                 </span>
                             </td>
                         </tr>
                         @endforeach
                     </tbody>
                 </table>
                 @else
                 <div class="text-muted" style="font-size:13px;">
                     Bạn chưa có đơn hàng nào. Bắt đầu mua sắm ngay!
                 </div>
                 @endif
             </div>

             <div class="card" data-aos="zoom-in">
                 <div class="card-header">
                     <div>
                         <div class="card-title">Gợi ý bạn bè</div>
                         <div class="card-subtitle">Những người bạn có thể quen biết</div>
                     </div>
                     <span class="chip-muted">Kết nối thêm</span>
                 </div>

                 <div class="divider"></div>

                 @if(isset($suggestedFriends) && $suggestedFriends->count())
                 <div class="product-grid friend-grid">
                     @foreach($suggestedFriends as $friend)
                     <a href="{{ route('user.show', $friend->id) }}"
                         class="product-card friend-card"
                         style="text-decoration: none; color: inherit;">
                         @php
                         $avatar = $friend->anh_dai_dien
                         ? 'public/storage/' . ltrim($friend->anh_dai_dien, '/')
                         : 'public/uploads/default.png';
                         @endphp

                         <img
                             src="{{ asset($avatar) }}"
                             alt="{{ $friend->name }}"
                             class="friend-avatar">

                         <div class="friend-name" title="{{ $friend->name }}">
                             {{ \Illuminate\Support\Str::limit($friend->name, 28) }}
                         </div>

                         @if(!empty($friend->mutual_count))
                         <div class="friend-mutual">
                             {{ $friend->mutual_count }} bạn chung
                         </div>
                         @endif

                         <div class="btn-soft friend-btn">
                             Xem thêm
                         </div>
                     </a>
                     @endforeach
                 </div>
                 @else
                 <div class="text-muted" style="font-size:13px;">
                     Hiện chưa có gợi ý bạn bè phù hợp.
                 </div>
                 @endif
             </div>



         </div>

         <div>
             <div class="card" data-aos="fade-left" style="margin-bottom: 18px;">
                 <div class="card-header">
                     <div>
                         <div class="card-title">Thông báo mới</div>
                         <div class="card-subtitle">Hoạt động mới nhất liên quan đến tài khoản</div>
                     </div>
                     <span class="chip-muted">
                         {{ $unreadNotificationsCount ?? 0 }} chưa đọc
                     </span>
                 </div>

                 <div class="divider"></div>

                 @if(isset($recentNotifications) && $recentNotifications->count())
                 @foreach($recentNotifications as $notify)
                 <div class="list-item">
                     <div class="list-dot primary"></div>
                     <div class="list-main">
                         {!! $notify->noi_dung !!}
                         <div class="list-time">
                             {{ \Carbon\Carbon::parse($notify->created_at)->diffForHumans() }}
                         </div>
                     </div>
                 </div>
                 @endforeach
                 @else
                 <div class="text-muted" style="font-size:13px;">
                     Hiện chưa có thông báo nào.
                 </div>
                 @endif
             </div>

             <div class="card" data-aos="fade-left" style="margin-bottom: 18px;">
                 <div class="card-header">
                     <div>
                         <div class="card-title">Tin nhắn gần đây</div>
                         <div class="card-subtitle">Tiếp tục cuộc trò chuyện với bạn bè</div>
                     </div>
                     <a href="" class="chip-muted">Mở chat</a>
                 </div>

                 <div class="divider"></div>

                 @if(isset($recentMessages) && $recentMessages->count())
                 @foreach($recentMessages as $msg)
                 <div class="list-item">
                     <img
                         src="{{ $msg->sender_avatar ? asset('public/storage/' . $msg->sender_avatar) : asset('public/uploads/default.png') }}"
                         alt="Avatar"
                         style="width:28px;height:28px;border-radius:999px;object-fit:cover;flex-shrink:0;">
                     <div class="list-main">
                         <strong>{{ $msg->sender_name }}</strong>
                         <div style="font-size:13px;color:#4b5563;">
                             {{ $msg->noi_dung ? \Illuminate\Support\Str::limit($msg->noi_dung, 40) : '[Hình ảnh / file]' }}
                         </div>
                         <div class="list-time">
                             {{ \Carbon\Carbon::parse($msg->ngay_gui)->diffForHumans() }}
                         </div>
                     </div>
                 </div>
                 @endforeach
                 @else
                 <div class="text-muted" style="font-size:13px;">
                     Bạn chưa có tin nhắn nào gần đây.
                 </div>
                 @endif
             </div>

         </div>

     </div>
 </div>
 <script src="{{ asset('public/js/hieuungso.js') }}"></script>
 @endsection