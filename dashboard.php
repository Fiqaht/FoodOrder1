<?php
require_once 'includes/auth.php';
requireLogin();

// 1. Menu Reference
$menuRef = [
    'nasi_lemak'   => ['name' => 'Nasi Lemak',   'price' => 5.00, 'image' => 'assets/images/nasi_lemak.png'],
    'chicken_chop' => ['name' => 'Chicken Chop',  'price' => 9.50, 'image' => 'assets/images/chicken_chop.png'],
    'burger'       => ['name' => 'Burger',         'price' => 6.50, 'image' => 'assets/images/burger.png'],
    'spaghetti'    => ['name' => 'Spaghetti',      'price' => 8.00, 'image' => 'assets/images/spaghetti.png'],
    'fried_rice'   => ['name' => 'Fried Rice',     'price' => 5.50, 'image' => 'assets/images/fried_rice.png'],
    'mee_goreng'   => ['name' => 'Mee Goreng',     'price' => 5.00, 'image' => 'assets/images/mee_goreng.png'],
];

if (!isset($_SESSION['order_history'])) {
    $_SESSION['order_history'] = [];
}

if (isset($_GET['remove_idx'])) {
    $idx = (int)$_GET['remove_idx'];
    if (isset($_SESSION['selected_food'][$idx])) {
        unset($_SESSION['selected_food'][$idx]);
        $_SESSION['selected_food'] = array_values($_SESSION['selected_food']); 
    }
    header("Location: dashboard.php?removed=1");
    exit;
}

if (isset($_GET['cancel_order'])) {
    unset($_SESSION['selected_food']); 
    header("Location: dashboard.php?cancelled=1");
    exit;
}

if (isset($_GET['checkout_order']) && !empty($_SESSION['selected_food'])) {
    $historyTotal = 0;
    $historyItems = [];
    
    foreach ($_SESSION['selected_food'] as $id) {
        if (isset($menuRef[$id])) {
            $historyTotal += $menuRef[$id]['price'];
            $historyItems[] = $menuRef[$id]['name'];
        }
    }
    
    $_SESSION['order_history'][] = [
        'date'  => date('d M Y, h:i A'),
        'items' => $historyItems,
        'total' => $historyTotal
    ];
    
    unset($_SESSION['selected_food']);
    header("Location: dashboard.php?checkout_success=1");
    exit;
}

$username     = sanitize($_SESSION['username']);
$selectedFood = $_SESSION['selected_food'] ?? [];
$loggedInAt   = isset($_SESSION['logged_in_at']) ? date('D, d M Y  H:i', $_SESSION['logged_in_at']) : 'N/A';

$total = 0;
foreach ($selectedFood as $id) {
    if (isset($menuRef[$id])) $total += $menuRef[$id]['price'];
}

$pageTitle = 'Order Summary';
include 'includes/header.php';
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
.welcome-banner {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border-radius: var(--radius-xl, 1.5rem); 
    color: white;
    padding: 2.5rem; 
    margin-bottom: 2rem;
    position: relative; 
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
.welcome-banner::after {
    content: '✨'; position: absolute; right: -1rem; top: 50%;
    transform: translateY(-50%); font-size: 8rem; opacity: 0.05;
}
.welcome-banner h2 { font-family:'Playfair Display',serif; font-weight:900; font-size:2rem; margin-bottom:0.25rem; }
.welcome-banner .username-hl { color: #4ade80; }
.welcome-banner small { color: rgba(255,255,255,0.6); font-size:0.85rem; }

.stat-card { 
    background:white; border: none; 
    border-radius: var(--radius-lg, 1rem); 
    padding: 1.5rem 1rem; text-align:center; 
    height:100%; display:flex; flex-direction:column; justify-content:center; 
    box-shadow: 0 4px 15px rgba(0,0,0,0.04);
    transition: transform 0.2s;
}
.stat-card:hover { transform: translateY(-3px); }
.stat-card .stat-num { font-family:'Playfair Display',serif; font-size:2.2rem; font-weight:900; color:#1e293b; line-height: 1; }
.stat-card .stat-label { font-size:0.8rem; color:#64748b; text-transform:uppercase; letter-spacing:1px; font-weight:700; margin-top:8px; }

.card-modern {
    background: white; border-radius: 1.25rem;
    box-shadow: 0 5px 20px rgba(0,0,0,0.03);
    border: 1px solid rgba(0,0,0,0.05);
}

.order-item {
    display:flex; align-items:center; gap:1.25rem; padding:1.25rem;
    border-radius:1rem; background:white; 
    border: 1px solid #f1f5f9; 
    box-shadow: 0 2px 8px rgba(0,0,0,0.02);
    transition: all 0.2s ease;
}
.order-item:hover { background:#f8fafc; border-color:#e2e8f0; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
.order-item .order-item-img {
    width: 65px; height: 65px; object-fit: cover;
    border-radius: 0.75rem; flex-shrink: 0;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
.order-item .food-name { font-weight:700; color:#1e293b; font-size: 1.05rem; }
.order-item .food-price { color:#16a34a; font-weight:800; font-size: 1.1rem; }

.btn-remove {
    color: #ef4444; background: #fef2f2; border: none;
    width: 35px; height: 35px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    text-decoration: none; transition: 0.2s;
}
.btn-remove:hover { background: #ef4444; color: white; transform: scale(1.1); }

.total-row {
    background: linear-gradient(135deg, #16a34a 0%, #22c55e 100%);
    border-radius: 1rem; padding: 1.25rem 1.5rem;
    color: white; font-weight: 800; font-size: 1.2rem;
    display: flex; justify-content: space-between; align-items: center;
    box-shadow: 0 4px 15px rgba(34, 197, 94, 0.3);
}

.empty-state { text-align:center; padding:4rem 1rem; color:#94a3b8; }
.empty-state .empty-icon { font-size:4.5rem; display:block; margin-bottom:1rem; opacity:0.4; }

.status-badge {
    display:inline-flex; align-items:center; gap:0.4rem;
    background:rgba(74, 222, 128, 0.15); color:#22c55e;
    border:1px solid rgba(74, 222, 128, 0.3); border-radius:2rem;
    padding:0.4rem 1rem; font-size:0.8rem; font-weight:700;
}

.btn-action { border-radius: 0.75rem; font-weight: 600; letter-spacing: 0.5px; transition: 0.2s; }
.btn-action:hover { transform: translateY(-2px); }

.history-item {
    background: #f8fafc; border-left: 4px solid #3b82f6;
    border-radius: 0.75rem; padding: 1rem 1.25rem; transition: 0.2s;
}
.history-item:hover { background: #f1f5f9; }
</style>

<div class="container mt-4 mb-5">
    <div class="row g-4">
        
        <div class="col-12 col-lg-7">
            
            <div class="welcome-banner">
                <div class="status-badge mb-3">
                    <i class="bi bi-circle-fill" style="font-size:0.5rem; color:#4ade80;"></i>
                    Active Session
                </div>
                <h2>Hello, <span class="username-hl"><?= $username ?></span>! 👋</h2>
                <p class="mb-2" style="color:rgba(255,255,255,0.8); font-size:0.95rem;">Here is your order summary & history</p>
                <small><i class="bi bi-clock me-1"></i>Logged in: <?= $loggedInAt ?></small>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-4">
                    <div class="stat-card">
                        <div class="stat-num"><?= count($selectedFood) ?></div>
                        <div class="stat-label">Items</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="stat-card">
                        <div class="stat-num" style="color:#16a34a; font-size:1.7rem;">RM <?= number_format($total, 2) ?></div>
                        <div class="stat-label">Total</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="stat-card">
                        <div class="stat-num" style="font-size:1.7rem; color:#f59e0b;"><i class="bi bi-hourglass-split"></i></div>
                        <div class="stat-label">Preparing</div>
                    </div>
                </div>
            </div>

            <div class="card-modern p-4 mb-4">
                <h5 class="fw-bold mb-4" style="font-family:'Playfair Display',serif; font-size:1.4rem; color: #1e293b;">
                    <i class="bi bi-receipt me-2 text-warning"></i>Active Order
                </h5>

                <?php if (empty($selectedFood)): ?>
                    <div class="empty-state" style="padding: 2rem 1rem;">
                        <span class="empty-icon" style="font-size: 3rem;">🍽</span>
                        <p class="fw-bold mb-3" style="font-size: 1.1rem; color: #64748b;">No active order right now.</p>
                        <a href="menu.php" class="btn btn-success btn-action px-4 py-2"><i class="bi bi-grid-3x3-gap me-2"></i>Browse Menu</a>
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-3 mb-4">
                        <?php foreach ($selectedFood as $idx => $id): ?>
                            <?php if (isset($menuRef[$id])): ?>
                            <div class="order-item">
                                <img src="<?= htmlspecialchars($menuRef[$id]['image']) ?>" 
                                     class="order-item-img" 
                                     alt="<?= htmlspecialchars($menuRef[$id]['name']) ?>">
                                <div>
                                    <div class="food-name"><?= htmlspecialchars($menuRef[$id]['name']) ?></div>
                                    <small class="text-muted fw-semibold">Item <?= $idx + 1 ?></small>
                                </div>
                                <div class="ms-auto d-flex align-items-center gap-3">
                                    <span class="food-price mb-0">RM <?= number_format($menuRef[$id]['price'], 2) ?></span>
                                    <a href="?remove_idx=<?= $idx ?>" class="btn-remove remove-item-btn" 
                                       data-name="<?= htmlspecialchars($menuRef[$id]['name']) ?>" title="Remove Item">
                                        <i class="bi bi-trash3-fill"></i>
                                    </a>
                                </div>
                            </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                    <div class="total-row mb-4">
                        <span><i class="bi bi-bag-check-fill me-2"></i>Order Total</span>
                        <span>RM <?= number_format($total, 2) ?></span>
                    </div>
                    <a href="?checkout_order=1" id="btnCheckout" class="btn btn-success w-100 py-3 btn-action" style="font-size: 1.1rem; box-shadow: 0 4px 15px rgba(34,197,94,0.3);">
                        <i class="bi bi-check2-circle me-2"></i>Checkout Now
                    </a>
                <?php endif; ?>
            </div>

            <div class="d-flex gap-3 flex-wrap">
                <a href="menu.php" class="btn btn-outline-secondary flex-grow-1 py-3 btn-action" style="border: 2px solid #cbd5e1; color: #475569;">
                    <i class="bi bi-arrow-left-circle-fill me-2"></i>Order More
                </a>
                <?php if (!empty($selectedFood)): ?>
                <a href="?cancel_order=1" id="btnCancelOrder" class="btn btn-outline-danger flex-grow-1 py-3 btn-action" style="border: 2px solid #fecaca;">
                    <i class="bi bi-x-circle-fill me-2"></i>Cancel Order
                </a>
                <?php endif; ?>
                <a href="logout.php" class="btn btn-danger flex-grow-1 py-3 btn-action">
                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                </a>
            </div>

        </div>

        <div class="col-12 col-lg-5">
            <?php if (!empty($_SESSION['order_history'])): ?>
            <div class="card-modern p-4 mb-4 h-100">
                <h5 class="fw-bold mb-4" style="font-family:'Playfair Display',serif; font-size:1.4rem; color: #1e293b;">
                    <i class="bi bi-clock-history me-2 text-primary"></i>Past Orders
                </h5>
                <div class="d-flex flex-column gap-3">
                    <?php foreach (array_reverse($_SESSION['order_history']) as $history): ?>
                    <div class="history-item">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <small class="text-muted fw-bold"><i class="bi bi-calendar-event me-2"></i><?= $history['date'] ?></small>
                            <span class="badge bg-success rounded-pill px-3 py-2">RM <?= number_format($history['total'], 2) ?></span>
                        </div>
                        <div style="font-size: 0.95rem; color: #475569;" class="fw-semibold">
                            <i class="bi bi-box-seam me-2"></i><?= implode(', ', $history['items']) ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php else: ?>
            <div class="card-modern p-4 mb-4 text-center h-100 d-flex flex-column justify-content-center">
                <div class="empty-state" style="padding: 2rem 1rem;">
                    <span class="empty-icon" style="font-size: 2.5rem;"><i class="bi bi-clock-history"></i></span>
                    <p class="fw-bold mb-0" style="font-size: 1rem; color: #64748b;">No past orders yet.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    const urlParams = new URLSearchParams(window.location.search);

    // ── CHECKOUT SUCCESS ──
    if (urlParams.has('checkout_success')) {
        Swal.fire({
            title: 'Payment Successful! 🎉',
            text: 'Your order has been placed and moved to history.',
            icon: 'success',
            confirmButtonColor: '#22c55e',
            confirmButtonText: 'Great!'
        }).then(() => {
            window.history.replaceState(null, null, window.location.pathname);
        });
    }

    // ── ITEM REMOVED SUCCESS ──
    if (urlParams.has('removed')) {
        Swal.fire({
            title: 'Item Removed!',
            text: 'The item has been removed from your order.',
            icon: 'success',
            confirmButtonColor: '#22c55e',
            confirmButtonText: 'OK',
            timer: 2500,
            timerProgressBar: true,
            showConfirmButton: false
        }).then(() => {
            window.history.replaceState(null, null, window.location.pathname);
        });
    }

    // ── CANCEL ORDER SUCCESS ──
    if (urlParams.has('cancelled')) {
        Swal.fire({
            title: 'Order Cancelled',
            text: 'Your order has been cancelled.',
            icon: 'info',
            confirmButtonColor: '#64748b',
            confirmButtonText: 'OK',
            timer: 2500,
            timerProgressBar: true,
            showConfirmButton: false
        }).then(() => {
            window.history.replaceState(null, null, window.location.pathname);
        });
    }

    // ── CANCEL ORDER CONFIRM ──
    const cancelBtn = document.getElementById('btnCancelOrder');
    if (cancelBtn) {
        cancelBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            Swal.fire({
                title: 'Cancel the whole order?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, cancel it!',
                cancelButtonText: 'No, keep it'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        });
    }

    // ── REMOVE ITEM CONFIRM + SUCCESS ──
    document.querySelectorAll('.remove-item-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const href     = this.getAttribute('href');
            const itemName = this.getAttribute('data-name');

            Swal.fire({
                title: 'Remove item?',
                html: `Are you sure you want to remove <b>${itemName}</b> from your order?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, remove it!',
                cancelButtonText: 'No, keep it'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect — success noti will show on reload via ?removed=1
                    window.location.href = href;
                }
            });
        });
    });

    // ── CHECKOUT CONFIRM ──
    const checkoutBtn = document.getElementById('btnCheckout');
    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            Swal.fire({
                title: 'Proceed to Checkout?',
                text: 'Total amount will be finalized.',
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#22c55e',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, Pay Now!',
                cancelButtonText: 'Not yet'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        });
    }

});
</script>

<?php include 'includes/footer.php'; ?>