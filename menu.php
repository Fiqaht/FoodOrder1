<?php
require_once 'includes/auth.php';
requireLogin();

$menu = [
    ['id'=>'nasi_lemak',   'name'=>'Nasi Lemak',   'price'=>5.00, 'image'=>'assets/images/nasi_lemak.png',   'desc'=>'Fragrant coconut rice with sambal, anchovies & egg', 'tag'=>'Malaysian'],
    ['id'=>'chicken_chop', 'name'=>'Chicken Chop', 'price'=>9.50, 'image'=>'assets/images/chicken_chop.png', 'desc'=>'Grilled chicken with mushroom sauce & fries',          'tag'=>'Western'],
    ['id'=>'burger',       'name'=>'Burger',        'price'=>6.50, 'image'=>'assets/images/burger.png',       'desc'=>'Juicy beef patty with fresh veggies & special sauce', 'tag'=>'Fast Food'],
    ['id'=>'spaghetti',    'name'=>'Spaghetti',     'price'=>8.00, 'image'=>'assets/images/spaghetti.png',    'desc'=>'Spaghetti bolognese with rich meat sauce',            'tag'=>'Western'],
    ['id'=>'fried_rice',   'name'=>'Fried Rice',    'price'=>5.50, 'image'=>'assets/images/fried_rice.png',   'desc'=>'Wok-fried rice with egg, vegetables & soy sauce',    'tag'=>'Malaysian'],
    ['id'=>'mee_goreng',   'name'=>'Mee Goreng',    'price'=>5.00, 'image'=>'assets/images/mee_goreng.png',   'desc'=>'Stir-fried noodles with egg & spicy sauce',           'tag'=>'Malaysian'],
];

$errors = [];
$csrf = generateCSRF();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRF($_POST['csrf_token'] ?? '')) {
        $errors[] = "Invalid form submission.";
    } else {
        $selected = $_POST['food'] ?? [];
        if (empty($selected)) {
            $errors[] = "Please select at least one food item.";
        } else {
            $valid_ids      = array_column($menu, 'id');
            $safe_selection = array_filter($selected, fn($id) => in_array($id, $valid_ids));
            if (empty($safe_selection)) {
                $errors[] = "Invalid selection.";
            } else {
                $existing_order            = $_SESSION['selected_food'] ?? [];
                $_SESSION['selected_food'] = array_merge($existing_order, array_values($safe_selection));
                header("Location: dashboard.php");
                exit();
            }
        }
    }
}

$pageTitle = 'Food Menu';
include 'includes/header.php';
?>

<style>
/* ── Bagi content area stretch supaya footer sentiasa kat bawah ── */
.page-wrapper {
    display: flex;
    flex-direction: column;
}
.menu-content {
    flex: 1;
    padding-bottom: 120px; /* ruang untuk floating order bar */
}

/* ── FILTER BUTTONS ── */
.filter-btn {
    border-radius: 20px;
    font-weight: 600;
    padding: 0.4rem 1.2rem;
    transition: all 0.2s ease;
}
.filter-btn.active {
    background-color: #16a34a;
    color: white;
    border-color: #16a34a;
}

/* ── MENU CARDS ── */
.menu-item-col { transition: all 0.4s ease; }

.menu-card {
    background: white;
    border: 2px solid #e2e8f0;
    border-radius: 1rem;
    transition: 0.25s;
    cursor: pointer;
    overflow: hidden;
    position: relative;
    display: block;
    height: 100%;
}
.menu-card:hover {
    transform: translateY(-5px);
    border-color: #16a34a;
    box-shadow: 0 10px 20px rgba(0,0,0,0.08);
}
.menu-card.selected {
    border-color: #16a34a;
    background: #f0fdf4;
}

.food-img {
    width: 100%;
    height: 130px;
    object-fit: cover;
}

.food-content { padding: 0.6rem 1rem; text-align: center; }

.food-tag {
    font-size: 0.7rem;
    background: #ffe8b6;
    padding: 3px 8px;
    border-radius: 20px;
    display: inline-block;
    margin-bottom: 5px;
    font-weight: 600;
    color: #b45309;
}

.food-name  { font-weight: bold; font-size: 1rem; color: #1e293b; margin-bottom: 0.1rem; }
.food-desc  { font-size: 0.75rem; color: #64748b; margin-top: 0.1rem; line-height: 1.3; }
.food-price { color: #16a34a; font-weight: 800; margin-top: 5px; font-size: 1rem; }

/* ── CHECKMARK BADGE ── */
.check-badge {
    position: absolute; top: 10px; right: 10px;
    background: #16a34a; color: white;
    border-radius: 50%; width: 28px; height: 28px;
    display: flex; align-items: center; justify-content: center;
    opacity: 0; transition: 0.2s;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    font-weight: bold;
}
.menu-card.selected .check-badge { opacity: 1; }
input[type=checkbox] { display: none; }

/* ── FLOATING ORDER BAR ── */
.order-bar {
    position: fixed;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    width: 90%;
    max-width: 600px;
    z-index: 1000;
}
.order-bar-inner {
    background: #0f172a;
    color: white;
    padding: 12px 15px;
    border-radius: 100px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    opacity: 0;
    transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    transform: translateY(20px);
    pointer-events: none;
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
}
.order-bar-inner.show {
    opacity: 1;
    transform: translateY(0);
    pointer-events: auto;
}
</style>

<div class="menu-content">
    <div class="container mt-4">

        <h2 class="text-center mb-4 fw-bold" style="font-family:'Playfair Display',serif; color:#1e293b;">
            🍽️ Today's Menu
        </h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger rounded-4"><?= htmlspecialchars($errors[0]) ?></div>
        <?php endif; ?>

        <!-- FILTER BUTTONS -->
        <div class="d-flex justify-content-center gap-2 mb-4 flex-wrap">
            <button type="button" class="btn btn-outline-success filter-btn active" data-filter="all">All</button>
            <button type="button" class="btn btn-outline-success filter-btn" data-filter="Malaysian">Malaysian</button>
            <button type="button" class="btn btn-outline-success filter-btn" data-filter="Western">Western</button>
            <button type="button" class="btn btn-outline-success filter-btn" data-filter="Fast Food">Fast Food</button>
        </div>

        <form method="POST" id="menuForm">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

            <!-- MENU GRID -->
            <div class="row g-4" id="menuGrid">
                <?php foreach ($menu as $item): ?>
                <div class="col-6 col-md-4 menu-item-col" data-category="<?= $item['tag'] ?>">
                    <label class="menu-card" for="food_<?= $item['id'] ?>">
                        <div class="check-badge"><i class="bi bi-check"></i></div>
                        <input type="checkbox" class="food-checkbox"
                            id="food_<?= $item['id'] ?>"
                            name="food[]"
                            value="<?= $item['id'] ?>"
                            data-name="<?= htmlspecialchars($item['name']) ?>">
                        <img src="<?= htmlspecialchars($item['image']) ?>" class="food-img" alt="<?= htmlspecialchars($item['name']) ?>">
                        <div class="food-content">
                            <div class="food-tag"><?= htmlspecialchars($item['tag']) ?></div>
                            <div class="food-name"><?= htmlspecialchars($item['name']) ?></div>
                            <div class="food-desc"><?= htmlspecialchars($item['desc']) ?></div>
                            <div class="food-price">RM <?= number_format($item['price'], 2) ?></div>
                        </div>
                    </label>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- FLOATING ORDER BAR -->
            <div class="order-bar">
                <div class="order-bar-inner" id="orderBar">
                    <div style="flex-grow:1; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; margin-right:15px; padding-left:10px;">
                        <span id="count" class="fw-bold" style="font-size:1.1rem;">0 item</span>
                        <span id="selectedNames" style="color:#cbd5e1; font-size:0.9rem; margin-left:5px;"></span>
                    </div>
                    <button type="submit" class="btn btn-success fw-bold px-4 py-2" style="border-radius:50px; white-space:nowrap;">
                        Proceed to Cart <i class="bi bi-arrow-right-circle ms-1"></i>
                    </button>
                </div>
            </div>

        </form>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── SELECTION & ORDER BAR ──
    const bar           = document.getElementById('orderBar');
    const countEl       = document.getElementById('count');
    const namesEl       = document.getElementById('selectedNames');
    const checkboxes    = document.querySelectorAll('.food-checkbox');

    function updateBar() {
        const checked = document.querySelectorAll('.food-checkbox:checked');
        const n = checked.length;
        countEl.innerText = n + (n > 1 ? ' items' : ' item');
        const names = [...checked].map(cb => cb.getAttribute('data-name'));
        namesEl.innerText = names.length ? '- ' + names.join(', ') : '';
        bar.classList.toggle('show', n > 0);
    }

    checkboxes.forEach(cb => {
        cb.addEventListener('change', function () {
            this.closest('.menu-card').classList.toggle('selected', this.checked);
            updateBar();
        });
    });

    // ── FILTER BUTTONS ──
    const filterBtns = document.querySelectorAll('.filter-btn');
    const menuItems  = document.querySelectorAll('.menu-item-col');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => {
                b.classList.remove('active', 'btn-success');
                b.classList.add('btn-outline-success');
            });
            btn.classList.remove('btn-outline-success');
            btn.classList.add('active', 'btn-success');

            const filter = btn.getAttribute('data-filter');

            menuItems.forEach(item => {
                const match = filter === 'all' || item.getAttribute('data-category') === filter;
                if (match) {
                    item.style.display = 'block';
                    setTimeout(() => { item.style.opacity = '1'; item.style.transform = 'scale(1)'; }, 50);
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'scale(0.8)';
                    setTimeout(() => { item.style.display = 'none'; }, 300);
                }
            });
        });
    });

});
</script>

<?php include 'includes/footer.php'; ?>