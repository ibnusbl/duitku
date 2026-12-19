@php
    $toastSuccess = session('success') ?? session('status');
    $toastError = session('error');
    $toastWarning = session('warning');
    $deadlineAlerts = $deadlineAlerts ?? [];
@endphp

@if ($toastSuccess || $toastError || $toastWarning || !empty($deadlineAlerts))
    <div id="duitku-toast-container"
         style="position: fixed; top: 14px; left: 0; right: 0; z-index: 99999; display: flex; flex-direction: column; align-items: center; gap: 12px; padding: 0 16px; pointer-events: none;">
        @if ($toastSuccess)
            <div class="duitku-toast"
                 data-duitku-toast
                 style="pointer-events: auto; width: 100%; max-width: 512px; display: flex; align-items: center; gap: 14px; border-radius: 24px; border: 1px solid #cbd5e1; background-color: #ffffff; padding: 10px 14px 10px 12px; box-shadow: 0 16px 38px rgba(15, 23, 42, 0.24); opacity: 0; transform: translateY(-16px); transition: opacity 260ms ease, transform 260ms ease;">
                <div style="width: 44px; height: 44px; border-radius: 13px; background: linear-gradient(135deg, #3b82f6, #4f46e5); color: #ffffff; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <svg style="width: 20px; height: 20px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h14a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2H4V7Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 12h4" />
                    </svg>
                </div>
                <div style="min-width: 0; flex: 1;">
                    <div style="font-size: 13px; font-weight: 700; color: #0f172a; line-height: 1.25;">DuitKu</div>
                    <div style="font-size: 13px; color: #334155; line-height: 1.35; margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $toastSuccess }}</div>
                </div>
                <div style="display: flex; align-items: center; gap: 6px; flex-shrink: 0; align-self: flex-start; padding-top: 2px;">
                    <span class="duitku-toast-time" style="font-size: 11px; font-weight: 500; color: #64748b; font-variant-numeric: tabular-nums;">Baru saja</span>
                    <button type="button"
                            class="duitku-toast-close"
                            aria-label="Tutup"
                            style="width: 20px; height: 20px; border-radius: 9999px; border: none; background-color: #f1f5f9; color: #475569; font-size: 14px; line-height: 1; cursor: pointer;">&times;</button>
                </div>
            </div>
        @endif

        @if ($toastError)
            <div class="duitku-toast"
                 data-duitku-toast
                 style="pointer-events: auto; width: 100%; max-width: 512px; display: flex; align-items: center; gap: 14px; border-radius: 24px; border: 1px solid #fecdd3; background-color: #fff1f2; padding: 10px 14px 10px 12px; box-shadow: 0 16px 38px rgba(15, 23, 42, 0.24); opacity: 0; transform: translateY(-16px); transition: opacity 260ms ease, transform 260ms ease;">
                <div style="width: 44px; height: 44px; border-radius: 13px; background: linear-gradient(135deg, #f43f5e, #dc2626); color: #ffffff; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-weight: 700; font-size: 18px;">!</div>
                <div style="min-width: 0; flex: 1;">
                    <div style="font-size: 13px; font-weight: 700; color: #881337; line-height: 1.25;">DuitKu</div>
                    <div style="font-size: 13px; color: #9f1239; line-height: 1.35; margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $toastError }}</div>
                </div>
                <div style="display: flex; align-items: center; gap: 6px; flex-shrink: 0; align-self: flex-start; padding-top: 2px;">
                    <span class="duitku-toast-time" style="font-size: 11px; font-weight: 500; color: #e11d48; font-variant-numeric: tabular-nums;">Baru saja</span>
                    <button type="button"
                            class="duitku-toast-close"
                            aria-label="Tutup"
                            style="width: 20px; height: 20px; border-radius: 9999px; border: none; background-color: #ffe4e6; color: #be123c; font-size: 14px; line-height: 1; cursor: pointer;">&times;</button>
                </div>
            </div>
        @endif

        @if ($toastWarning)
            <div class="duitku-toast"
                 data-duitku-toast
                 style="pointer-events: auto; width: 100%; max-width: 512px; display: flex; align-items: center; gap: 14px; border-radius: 24px; border: 1px solid #fde68a; background-color: #fffbeb; padding: 10px 14px 10px 12px; box-shadow: 0 16px 38px rgba(15, 23, 42, 0.24); opacity: 0; transform: translateY(-16px); transition: opacity 260ms ease, transform 260ms ease;">
                <div style="width: 44px; height: 44px; border-radius: 13px; background: linear-gradient(135deg, #f59e0b, #ea580c); color: #ffffff; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-weight: 700; font-size: 18px;">D</div>
                <div style="min-width: 0; flex: 1;">
                    <div style="font-size: 13px; font-weight: 700; color: #78350f; line-height: 1.25;">DuitKu</div>
                    <div style="font-size: 13px; color: #92400e; line-height: 1.35; margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $toastWarning }}</div>
                </div>
                <div style="display: flex; align-items: center; gap: 6px; flex-shrink: 0; align-self: flex-start; padding-top: 2px;">
                    <span class="duitku-toast-time" style="font-size: 11px; font-weight: 500; color: #d97706; font-variant-numeric: tabular-nums;">Baru saja</span>
                    <button type="button"
                            class="duitku-toast-close"
                            aria-label="Tutup"
                            style="width: 20px; height: 20px; border-radius: 9999px; border: none; background-color: #fef3c7; color: #b45309; font-size: 14px; line-height: 1; cursor: pointer;">&times;</button>
                </div>
            </div>
        @endif

        @foreach ($deadlineAlerts as $alert)
            <div class="duitku-toast"
                 data-duitku-toast
                 style="pointer-events: auto; width: 100%; max-width: 512px; display: flex; align-items: center; gap: 14px; border-radius: 24px; border: 1px solid #cbd5e1; background-color: #ffffff; padding: 10px 14px 10px 12px; box-shadow: 0 16px 38px rgba(15, 23, 42, 0.24); opacity: 0; transform: translateY(-16px); transition: opacity 260ms ease, transform 260ms ease;">
                <div style="width: 44px; height: 44px; border-radius: 13px; background: linear-gradient(135deg, #f43f5e, #f59e0b); color: #ffffff; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-weight: 700; font-size: 18px;">D</div>
                <div style="min-width: 0; flex: 1;">
                    <div style="font-size: 13px; font-weight: 700; color: #0f172a; line-height: 1.25;">Deadline Tugas</div>
                    <div style="font-size: 13px; color: #334155; line-height: 1.35; margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $alert }}</div>
                </div>
                <div style="display: flex; align-items: center; gap: 6px; flex-shrink: 0; align-self: flex-start; padding-top: 2px;">
                    <span class="duitku-toast-time" style="font-size: 11px; font-weight: 500; color: #64748b; font-variant-numeric: tabular-nums;">Baru saja</span>
                    <button type="button"
                            class="duitku-toast-close"
                            aria-label="Tutup"
                            style="width: 20px; height: 20px; border-radius: 9999px; border: none; background-color: #f1f5f9; color: #475569; font-size: 14px; line-height: 1; cursor: pointer;">&times;</button>
                </div>
            </div>
        @endforeach
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.getElementById('duitku-toast-container');
            if (container && container.parentElement !== document.body) {
                document.body.appendChild(container);
            }

            const nowTime = new Date().toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit'
            });

            document.querySelectorAll('.duitku-toast-time').forEach(function (el) {
                el.textContent = nowTime;
            });

            document.querySelectorAll('[data-duitku-toast]').forEach(function (toast, index) {
                requestAnimationFrame(function () {
                    setTimeout(function () {
                        toast.style.opacity = '1';
                        toast.style.transform = 'translateY(0)';
                    }, index * 80);
                });

                const closeBtn = toast.querySelector('.duitku-toast-close');
                const removeToast = function () {
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateY(-16px)';
                    setTimeout(function () { toast.remove(); }, 280);
                };

                if (closeBtn) closeBtn.addEventListener('click', removeToast);
                setTimeout(removeToast, 5000 + (index * 400));
            });
        });
    </script>
@endif