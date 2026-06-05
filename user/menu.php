<?php 
include '../includes/db.php'; 
$table_number = isset($_GET['table']) ? htmlspecialchars($_GET['table']) : 'Lounge';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>OZONE | Signature Experience</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,400&family=Montserrat:wght@200;300;400;500&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        :root {
            --bg-silk: #FAF9F6;
            --text-ebony: #121212;
            --text-gold: #B8860B;
            --m-red: #B41F3A;
            --fine-line: rgba(18, 18, 18, 0.08);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; -webkit-font-smoothing: antialiased; }
        body { background: var(--bg-silk); color: var(--text-ebony); font-family: 'Montserrat', sans-serif; }

        /* Elegant Entrance */
        .fade-in { animation: fadeIn 1.2s ease-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }

        header { 
            text-align: center; 
            padding: 60px 20px; 
            background: #fff; 
            position: sticky; 
            top: 0; 
            z-index: 100;
            border-bottom: 1px solid var(--fine-line);
        }
        .brand { font-family: 'Cormorant Garamond', serif; font-size: 32px; letter-spacing: 0.3em; text-transform: uppercase; margin-bottom: 10px; }
        .table-tag { font-size: 10px; text-transform: uppercase; letter-spacing: 0.25em; color: #888; }

        .menu-container { max-width: 700px; margin: 0 auto; padding: 60px 24px; }
        
        .category-header {
            font-family: 'Cormorant Garamond', serif;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.4em;
            color: var(--text-gold);
            text-align: center;
            margin: 60px 0 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
        }
        .category-header::before, .category-header::after { content: ''; height: 1px; width: 40px; background: var(--text-gold); opacity: 0.3; }

        .menu-item { 
            margin-bottom: 45px; 
            display: flex; 
            justify-content: space-between; 
            align-items: flex-end;
            padding-bottom: 15px;
            border-bottom: 1px dashed var(--fine-line);
            transition: all 0.3s ease;
        }
        .menu-item:hover { border-bottom-color: var(--text-gold); transform: translateX(5px); }

        .item-main { flex: 1; }
        .item-name { font-family: 'Cormorant Garamond', serif; font-size: 24px; font-weight: 400; margin-bottom: 5px; }
        .item-price { font-size: 14px; font-weight: 500; letter-spacing: 1px; }
        
        .btn-add-minimal {
            background: transparent;
            border: 1px solid var(--text-ebony);
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.4s;
            margin-left: 20px;
        }
        .btn-add-minimal:hover { background: var(--text-ebony); color: #fff; transform: rotate(90deg); }

        /* Floating Cart */
        .cart-bar {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%) translateY(100px);
            background: var(--text-ebony);
            color: #fff;
            padding: 15px 30px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            gap: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            transition: transform 0.6s cubic-bezier(0.2, 1, 0.2, 1);
            z-index: 1000;
        }
        .cart-bar.active { transform: translateX(-50%) translateY(0); }
        .cart-info { font-size: 12px; text-transform: uppercase; letter-spacing: 2px; }
        .cart-total { font-family: 'Cormorant Garamond', serif; font-size: 20px; color: var(--text-gold); }
        .btn-checkout-luxe {
            background: #fff;
            color: #000;
            border: none;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 10px;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
        }

        /* Modaluxe */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.9);
            backdrop-filter: blur(10px);
            z-index: 2000;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.5s ease;
        }
        .modal-overlay.active { opacity: 1; pointer-events: auto; }
        .modal-window {
            background: var(--bg-silk);
            width: 90%;
            max-width: 450px;
            padding: 50px;
            border-radius: 2px;
            text-align: center;
            transform: scale(0.9);
            transition: transform 0.5s cubic-bezier(0.2, 1, 0.2, 1);
        }
        .modal-overlay.active .modal-window { transform: scale(1); }
        .modal-title { font-family: 'Cormorant Garamond', serif; font-size: 32px; margin-bottom: 10px; }
        
        .input-luxe {
            width: 100%;
            padding: 15px;
            background: transparent;
            border: none;
            border-bottom: 1px solid var(--fine-line);
            margin-bottom: 25px;
            text-align: center;
            font-family: inherit;
            outline: none;
            transition: border-color 0.3s;
        }
        .input-luxe:focus { border-bottom-color: var(--text-gold); }

        .btn-confirm-luxe {
            width: 100%;
            padding: 20px;
            background: var(--text-ebony);
            color: #fff;
            border: none;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
        }
    </style>
</head>
<body class="fade-in">

    <header>
        <div class="brand">OZONE</div>
        <div class="table-tag">Private Table <?= $table_number ?></div>
    </header>

    <main class="menu-container">
        <?php
        $categories = ['Food' => 'Culinary Delights', 'Drink' => 'Curated Spirits'];
        foreach($categories as $cat => $title):
            $res = $conn->query("SELECT * FROM resto_bar_items WHERE category='$cat' AND is_available=1");
            if($res->num_rows > 0):
        ?>
            <div class="category-header"><?= $title ?></div>
            <?php while($item = $res->fetch_assoc()): ?>
                <div class="menu-item">
                    <div class="item-main">
                        <h3 class="item-name"><?= $item['name'] ?></h3>
                        <div class="item-price"><?= number_format($item['price']) ?> RWF</div>
                    </div>
                    <button class="btn-add-minimal" onclick="addToCart('<?= addslashes($item['name']) ?>', <?= $item['price'] ?>)">
                        <i class="ph ph-plus"></i>
                    </button>
                </div>
            <?php endwhile; ?>
        <?php endif; endforeach; ?>
    </main>

    <div class="cart-bar" id="cartBar">
        <div class="cart-info">
            <span id="cartCount">0</span> SELECTIONS
        </div>
        <div class="cart-total" id="cartTotal">0 RWF</div>
        <button class="btn-checkout-luxe" onclick="openOrder()">Order</button>
    </div>

    <div class="modal-overlay" id="orderModal">
        <div class="modal-window">
            <h2 class="modal-title">Finalize Order</h2>
            <p style="font-size: 11px; text-transform: uppercase; letter-spacing: 2px; color: #888; margin-bottom: 40px;">Table <?= $table_number ?></p>
            
            <input type="number" id="tableNo" class="input-luxe" value="<?= is_numeric($table_number) ? $table_number : '' ?>" placeholder="Table Number">
            
            <select id="payMethod" class="input-luxe" onchange="toggleMomo(this.value)">
                <option value="Cash">Settlement at Table</option>
                <option value="MoMo">Mobile Money</option>
            </select>
            
            <input type="text" id="momoNum" class="input-luxe" style="display:none;" placeholder="MoMo Phone Number">
            
            <button class="btn-confirm-luxe" id="submitBtn" onclick="submitOrder()">Place Order</button>
            <button onclick="closeOrder()" style="background:none; border:none; margin-top:20px; font-size:10px; text-transform:uppercase; letter-spacing:1px; cursor:pointer; opacity:0.5;">Cancel</button>
        </div>
    </div>

    <script>
        let cart = [];
        let total = 0;

        function addToCart(name, price) {
            cart.push({name, price});
            total += price;
            updateUI();
        }

        function updateUI() {
            document.getElementById('cartCount').innerText = cart.length;
            document.getElementById('cartTotal').innerText = total.toLocaleString() + ' RWF';
            if(cart.length > 0) document.getElementById('cartBar').classList.add('active');
        }

        function openOrder() { document.getElementById('orderModal').classList.add('active'); }
        function closeOrder() { document.getElementById('orderModal').classList.remove('active'); }
        
        function toggleMomo(v) { document.getElementById('momoNum').style.display = (v==='MoMo') ? 'block' : 'none'; }

        function submitOrder() {
            const table = document.getElementById('tableNo').value;
            if(!table) return alert("Please specify your table.");

            const btn = document.getElementById('submitBtn');
            btn.innerText = "Transmitting...";
            btn.disabled = true;

            fetch('process_order.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    table: table,
                    total: total,
                    method: document.getElementById('payMethod').value,
                    phone: document.getElementById('momoNum').value,
                    items: cart
                })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    alert("Your request has been received by our sommelier.");
                    location.reload();
                }
            });
        }
    </script>
</body>
</html>