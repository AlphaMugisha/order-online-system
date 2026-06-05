<?php include '../includes/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kigali Marriott | Digital Menu</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        .premium-bg { background-image: url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'); }
        
        .container { max-width: 900px; margin: 40px auto; padding: 0 20px; }
        
        header { 
            padding: 40px 0; 
            text-align: center; 
            position: relative;
        }
        
        .marriott-title { 
            font-family: 'Cormorant Garamond', serif; 
            font-size: 2.5rem; 
            letter-spacing: 6px; 
            text-transform: uppercase; 
            margin-bottom: 5px;
            color: #fff;
        }

        .category-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            color: var(--p-gold);
            margin: 60px 0 30px;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .category-title::after { content: ''; flex: 1; height: 1px; background: rgba(212, 175, 55, 0.3); }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 20px;
        }

        .item-card {
            padding: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: var(--p-transition);
        }
        .item-card:hover { border-color: var(--p-gold); transform: translateY(-5px); }

        .item-name { font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; font-weight: 400; margin-bottom: 5px; }
        .item-price { color: var(--p-gold); font-weight: 700; letter-spacing: 1px; }

        .sold-out { opacity: 0.4; pointer-events: none; grayscale: 1; }

        #cart-panel {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 380px;
            padding: 30px;
            transform: translateY(150%);
            transition: var(--p-transition);
            z-index: 2000;
        }
        #cart-panel.active { transform: translateY(0); }

        @media (max-width: 480px) {
            .menu-grid { grid-template-columns: 1fr; }
            #cart-panel { width: calc(100% - 40px); right: 20px; }
        }
    </style>
</head>
<body>

<div class="premium-bg"></div>
<div class="premium-overlay"></div>

<header class="animate-up">
    <div style="position: absolute; left: 20px; top: 10px;">
        <a href="../admin/login.php" style="color: var(--p-gold); font-size: 1.5rem;"><i class="ph-bold ph-user-gear"></i></a>
    </div>
    <div class="marriott-title">Kigali Marriott</div>
    <p style="text-transform: uppercase; letter-spacing: 4px; font-size: 0.7rem; color: var(--p-text-muted);">Digital Dining Experience</p>
    
    <div style="margin-top: 20px; display: flex; justify-content: center; gap: 10px;">
        <button onclick="changeLang('en')" class="glass-btn" style="padding: 5px 15px; font-size: 0.6rem;">EN</button>
        <button onclick="changeLang('rw')" class="glass-btn" style="padding: 5px 15px; font-size: 0.6rem;">RW</button>
    </div>
</header>

<div class="container animate-up delay-1">
    <div class="search-wrapper" style="margin-bottom: 40px;">
        <input type="text" id="menuSearch" class="glass-input" placeholder="Search our exquisite menu..." onkeyup="filterMenu()" style="padding-left: 50px;">
        <i class="ph ph-magnifying-glass" style="position:absolute; left:20px; top:50%; transform:translateY(-50%); color:var(--p-gold);"></i>
    </div>

    <div class="category-title" id="ui-food-head">All-Day Dining</div>
    <div class="menu-grid">
        <?php
        $food = $conn->query("SELECT * FROM resto_bar_items WHERE category='Food'");
        while($row = $food->fetch_assoc()): ?>
            <div class="glass-card item-card <?php echo ($row['is_available'] == 0) ? 'sold-out' : ''; ?>" data-name="<?php echo strtolower($row['name']); ?>">
                <div>
                    <h3 class="item-name"><?php echo $row['name']; ?></h3>
                    <div class="item-price"><?php echo number_format($row['price']); ?> RWF</div>
                </div>
                <button class="glass-btn primary" onclick="addToCart('<?php echo $row['name']; ?>', <?php echo $row['price']; ?>)" <?php echo ($row['is_available'] == 0) ? 'disabled' : ''; ?>>
                    <i class="ph-bold ph-plus"></i>
                </button>
            </div>
        <?php endwhile; ?>
    </div>

    <div class="category-title" id="ui-drink-head">Beverages</div>
    <div class="menu-grid">
        <?php
        $drinks = $conn->query("SELECT * FROM resto_bar_items WHERE category='Drink'");
        while($row = $drinks->fetch_assoc()): ?>
            <div class="glass-card item-card <?php echo ($row['is_available'] == 0) ? 'sold-out' : ''; ?>" data-name="<?php echo strtolower($row['name']); ?>">
                <div>
                    <h3 class="item-name"><?php echo $row['name']; ?></h3>
                    <div class="item-price"><?php echo number_format($row['price']); ?> RWF</div>
                    <select id="temp-<?php echo $row['id']; ?>" class="glass-input" style="margin-top:10px; padding:5px; font-size:0.7rem; width: auto;">
                        <option value="Chilled">Chilled</option>
                        <option value="Warm">Warm</option>
                        <option value="Normal">Normal</option>
                    </select>
                </div>
                <button class="glass-btn primary" onclick="addToCartWithTemp(<?php echo $row['id']; ?>, '<?php echo $row['name']; ?>', <?php echo $row['price']; ?>)">
                    <i class="ph-bold ph-plus"></i>
                </button>
            </div>
        <?php endwhile; ?>
    </div>

    <!-- Feedback Section -->
    <div class="glass-card animate-up delay-2" style="margin-top: 80px; padding: 40px;">
        <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 2rem; color: var(--p-gold); margin-bottom: 20px; text-align: center;">Guest Experience</h3>
        <form action="save_feedback.php" method="POST" style="max-width: 500px; margin: 0 auto;">
            <input type="text" name="customer_name" class="glass-input" placeholder="Your Name" required style="margin-bottom: 15px;">
            <select name="rating" class="glass-input" style="margin-bottom: 15px;">
                <option value="5">Excellent Service</option>
                <option value="4">Very Good</option>
                <option value="3">Average</option>
            </select>
            <textarea name="comments" class="glass-input" placeholder="Share your experience..." style="height: 100px; margin-bottom: 20px; resize: none;"></textarea>
            <button type="submit" class="glass-btn primary" style="width: 100%; justify-content: center;">Submit Review</button>
        </form>
    </div>
</div>

<div id="cart-panel" class="glass-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <div>
            <h2 id="cart-count-label" style="font-size: 0.8rem; text-transform: uppercase; color: var(--p-text-muted);">0 Items</h2>
            <div id="total-val" style="font-size: 1.8rem; font-family: 'Cormorant Garamond', serif; color: var(--p-gold);">0 RWF</div>
        </div>
        <i class="ph-fill ph-shopping-cart-simple" style="font-size: 2.5rem; color: var(--p-red); opacity: 0.8;"></i>
    </div>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 20px;">
        <input type="number" id="table-no" class="glass-input" placeholder="Table #">
        <select id="pay-method" class="glass-input" onchange="toggleMomo(this.value)">
            <option value="Cash">Cash</option>
            <option value="MoMo">MoMo</option>
        </select>
    </div>
    
    <input type="text" id="momo-num" class="glass-input" style="display:none; margin-bottom:20px;" placeholder="MoMo Number">
    
    <button id="ui-order-btn" class="glass-btn primary" style="width: 100%; justify-content: center; padding: 18px;" onclick="sendOrder()">Place Order</button>
</div>

<script>
    let cart = [];
    let total = 0;
    let currentLang = 'en';

    function addToCart(n, p) {
        cart.push({name: n, price: p});
        updateUI(p);
        feedbackEffect(event.currentTarget);
    }

    function addToCartWithTemp(id, name, price) {
        let temp = document.getElementById('temp-' + id).value;
        cart.push({name: name, price: price, temp: temp});
        updateUI(price);
        feedbackEffect(event.currentTarget);
    }

    function updateUI(p) {
        total += p;
        document.getElementById('cart-count-label').innerText = cart.length + ' Items Selected';
        document.getElementById('total-val').innerText = total.toLocaleString() + ' RWF';
        document.getElementById('cart-panel').classList.add('active');
    }

    function feedbackEffect(btn) {
        const icon = btn.querySelector('i');
        icon.className = 'ph-bold ph-check';
        btn.style.background = 'var(--p-gold)';
        setTimeout(() => {
            icon.className = 'ph-bold ph-plus';
            btn.style.background = '';
        }, 800);
    }

    function filterMenu() {
        let input = document.getElementById('menuSearch').value.toLowerCase();
        let items = document.getElementsByClassName('item-card');
        for (let i = 0; i < items.length; i++) {
            let itemName = items[i].getAttribute('data-name');
            items[i].parentElement.style.display = itemName.includes(input) ? 'block' : 'none';
        }
    }

    function toggleMomo(val) { 
        document.getElementById('momo-num').style.display = (val=='MoMo') ? 'block' : 'none'; 
    }

    function sendOrder() {
        const table = document.getElementById('table-no').value;
        if(!table || cart.length === 0) return alert("Please specify table and selections.");
        
        fetch('process_order.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ table, total, method: document.getElementById('pay-method').value, phone: document.getElementById('momo-num').value, items: cart })
        })
        .then(res => res.json())
        .then(data => { if(data.success) { alert("Your order is being prepared."); location.reload(); } });
    }
</script>

</body>
</html>