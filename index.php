<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Kigali Marriott Hotel | Dining</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        /* Official Marriott Brand Palette */
        :root { 
            --marriott-red: #B41F3A; 
            --chalkboard: #1C1C1C; 
            --slate: #4D4D4D;
            --linen: #F4F4F4; 
            --white: #FFFFFF;
            --gold: #d4af37;
        }

        body { 
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif; 
            background: var(--linen); 
            margin: 0; 
            padding-bottom: 200px; 
            color: var(--chalkboard);
        }

        header { 
            background: var(--chalkboard); 
            color: var(--white); 
            padding: 25px; 
            text-align: center; 
            border-bottom: 4px solid var(--marriott-red); 
            position: sticky; 
            top: 0; 
            z-index: 100;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }

        header h1 { margin: 0; letter-spacing: 2px; font-weight: 300; font-size: 1.6rem; }

        .lang-switch { position: absolute; top: 25px; right: 15px; display: flex; gap: 8px; }
        .lang-btn { 
            background: transparent; border: 1px solid var(--gold); color: var(--gold);
            padding: 5px 12px; border-radius: 2px; cursor: pointer; 
            font-size: 0.75rem; font-weight: bold; transition: 0.3s;
        }
        .lang-btn:hover { background: var(--gold); color: var(--chalkboard); }

        .container { max-width: 900px; margin: auto; padding: 25px; }
        
        #menuSearch { 
            width: 100%; padding: 15px; border-radius: 0; 
            border: 1px solid #ccc; box-sizing: border-box; outline: none;
            font-size: 1rem; margin-bottom: 30px;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
        }

        .category-title { 
            border-bottom: 2px solid var(--marriott-red); color: var(--marriott-red); 
            padding: 10px 0; margin: 40px 0 20px 0;
            text-transform: uppercase; letter-spacing: 2px; font-weight: bold; font-size: 1.1rem;
        }

        .item-card { 
            background: var(--white); padding: 20px; margin-bottom: 15px; 
            display: flex; justify-content: space-between; 
            align-items: center; border: 1px solid #e0e0e0;
            transition: transform 0.2s;
        }
        .item-card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.08); }

        .item-info h3 { margin: 0; font-size: 1.2rem; font-weight: 500; color: var(--chalkboard); }
        .price-tag { color: var(--marriott-red); font-weight: bold; margin-top: 5px; font-size: 1rem; }

        .temp-selector { 
            background: #fff; border: 1px solid #ddd; padding: 6px; 
            border-radius: 0; margin-top: 10px; font-size: 0.85rem; width: 100%;
        }

        .sold-out { opacity: 0.4; filter: grayscale(1); pointer-events: none; }
        .hidden { display: none !important; }

        button.add-btn { 
            background: var(--chalkboard); color: var(--gold); border: none; 
            padding: 12px 20px; border-radius: 0; cursor: pointer; 
            font-size: 0.85rem; text-transform: uppercase; font-weight: bold;
            transition: 0.3s;
        }
        button.add-btn:hover { background: var(--marriott-red); color: var(--white); }

        /* Luxury Order Panel */
       /* Amazing Floating Order Card - Bottom Right */
#cart-panel { 
    position: fixed; 
    bottom: 30px; 
    right: 30px; 
    width: 350px; 
    background: var(--chalkboard); 
    color: var(--white); 
    padding: 25px; 
    box-sizing: border-box; 
    border-top: 4px solid var(--marriott-red); 
    z-index: 1000;
    box-shadow: 0 10px 30px rgba(0,0,0,0.5); 
    border-radius: 8px; 
    transition: all 0.3s ease;
}

#cart-summary { 
    font-size: 1rem; 
    margin-bottom: 20px; 
    display: flex; 
    flex-direction: column; 
    gap: 8px;
    border-bottom: 1px solid #333;
    padding-bottom: 15px;
}

#cart-summary span b {
    color: var(--gold); 
}

.panel-inputs { 
    display: flex; 
    flex-direction: column; 
    gap: 12px; 
}

.panel-inputs input, .panel-inputs select { 
    width: 100%; 
    padding: 12px; 
    border: 1px solid #444; 
    background: #252525;
    color: white;
    font-size: 0.95rem;
    border-radius: 4px;
}

#ui-order-btn { 
    width: 100%; 
    background: var(--marriott-red); 
    color: white; 
    margin-top: 20px; 
    font-weight: bold; 
    padding: 16px; 
    border: none; 
    cursor: pointer; 
    text-transform: uppercase; 
    letter-spacing: 2px;
    font-size: 1.1rem;
    border-radius: 4px;
    transition: background 0.3s;
}

#ui-order-btn:hover {
    background: #d32f2f; 
}

/* Responsive adjustment for mobile screens */
@media (max-width: 480px) {
    #cart-panel {
        width: calc(100% - 40px);
        right: 20px;
        bottom: 20px;
        padding: 15px;
    }
}


        .panel-inputs { display: flex; gap: 15px; flex-wrap: wrap; }
        .panel-inputs input, .panel-inputs select { 
            flex: 1; min-width: 160px; padding: 12px; border: none; font-size: 0.95rem;
        }

        #ui-order-btn { 
            width: 100%; background: var(--marriott-red); color: white; 
            margin-top: 20px; font-weight: bold; padding: 16px; border: none; 
            cursor: pointer; text-transform: uppercase; letter-spacing: 2px;
            font-size: 1.1rem;
        }

        .feedback-section { 
            background: var(--white); padding: 30px; margin-top: 60px; 
            border: 1px solid #e0e0e0;
        }
        .feedback-section h3 { color: var(--marriott-red); border-bottom: 1px solid #eee; padding-bottom: 10px; }
    </style>
</head>
<body>

<header>
    <h1 id="ui-title">KIGALI MARRIOTT HOTEL</h1>
    <div class="lang-switch">
        <button class="lang-btn" onclick="changeLang('en')">ENGLISH</button>
        <button class="lang-btn" onclick="changeLang('rw')">KINYARWANDA</button>
    </div>
</header>

<div class="container">
    <input type="text" id="menuSearch" placeholder="Search our exquisite menu..." onkeyup="filterMenu()">

    <div class="category-title" id="ui-food-head">All-Day Dining</div>
    <?php
    $food = $conn->query("SELECT * FROM resto_bar_items WHERE category='Food'");
    while($row = $food->fetch_assoc()): ?>
        <div class="item-card <?php echo ($row['is_available'] == 0) ? 'sold-out' : ''; ?>" data-name="<?php echo strtolower($row['name']); ?>">
            <div class="item-info">
                <h3><?php echo $row['name']; ?></h3>
                <div class="price-tag"><?php echo number_format($row['price']); ?> RWF</div>
                <?php if($row['is_available'] == 0): ?><small style="color:var(--marriott-red);" class="ui-sold-text">UNAVAILABLE</small><?php endif; ?>
            </div>
            <button class="add-btn ui-add-btn" onclick="addToCart('<?php echo $row['name']; ?>', <?php echo $row['price']; ?>)" <?php echo ($row['is_available'] == 0) ? 'disabled' : ''; ?>>Order</button>
        </div>
    <?php endwhile; ?>

    <div class="category-title" id="ui-drink-head">Beverages</div>
    <?php
    $drinks = $conn->query("SELECT * FROM resto_bar_items WHERE category='Drink'");
    while($row = $drinks->fetch_assoc()): ?>
        <div class="item-card <?php echo ($row['is_available'] == 0) ? 'sold-out' : ''; ?>" data-name="<?php echo strtolower($row['name']); ?>">
            <div class="item-info">
                <h3><?php echo $row['name']; ?></h3>
                <div class="price-tag"><?php echo number_format($row['price']); ?> RWF</div>
                
                <select id="temp-<?php echo $row['id']; ?>" class="temp-selector">
                    <option value="Chilled">Chilled</option>
                    <option value="Warm">Warm</option>
                </select>
            </div>
            <button class="add-btn ui-add-btn" onclick="addToCartWithTemp(<?php echo $row['id']; ?>, '<?php echo $row['name']; ?>', <?php echo $row['price']; ?>)">Order</button>
        </div>
    <?php endwhile; ?>

    <div class="feedback-section">
        <h3 id="feedback-title">GUEST EXPERIENCE</h3>
        <form action="save_feedback.php" method="POST">
            <input type="text" name="customer_name" placeholder="Full Name" required style="width:100%; padding:12px; margin-bottom:12px; border:1px solid #ddd;">
            <select name="rating" style="width:100%; padding:12px; margin-bottom:12px; border:1px solid #ddd;">
                <option value="5">Excellent</option>
                <option value="4">Very Good</option>
                <option value="3">Average</option>
            </select>
            <textarea name="comments" placeholder="How was your dining experience?" style="width:100%; padding:12px; height:80px; border:1px solid #ddd;"></textarea>
            <button type="submit" style="background:var(--marriott-red); color:white; border:none; padding:12px 30px; cursor:pointer; font-weight:bold; margin-top:10px; text-transform:uppercase;">Submit Review</button>
        </form>
    </div>
</div>

<div id="cart-panel">
    <div id="cart-summary">
        <span><span class="ui-items">Selection</span>: <b id="item-count">0</b></span>
        <span><span class="ui-total">Subtotal</span>: <b id="total-val">0</b> RWF</span>
    </div>
    <div class="panel-inputs">
        <?php $t = isset($_GET['table']) ? $_GET['table'] : ''; ?>
        <input type="number" id="table-no" value="<?php echo $t; ?>" placeholder="Enter Table #">
        
        <select id="pay-method" onchange="toggleMomo(this.value)">
            <option value="Cash" class="ui-cash">Cash Payment</option>
            <option value="MoMo">Mobile Money (MoMo)</option>
        </select>
        
        <input type="text" id="momo-num" style="display:none;" placeholder="Enter MoMo Number">
    </div>
    <button id="ui-order-btn" onclick="sendOrder()">Submit Order</button>
</div>

<script>
    const langData = {
        'en': {
            'title': 'KIGALI MARRIOTT HOTEL',
            'search': 'Search our exquisite menu...',
            'food': 'All-Day Dining',
            'drinks': 'Beverages',
            'add': 'Order',
            'sold': 'UNAVAILABLE',
            'items': 'Selection',
            'total': 'Subtotal',
            'table': 'Table #',
            'cash': 'Cash Payment',
            'order': 'Submit Order',
            'success': 'Thank you. Your order has been submitted.'
        },
        'rw': {
            'title': 'KIGALI MARRIOTT HOTEL',
            'search': 'Shaka ibyo kurya...',
            'food': 'Ibiryo Biryoshye',
            'drinks': 'Ibinyobwa',
            'add': 'Ongeraho',
            'sold': 'BYASHIZE',
            'items': 'Ibyatoranyijwe',
            'total': 'Yose hamwe',
            'table': 'Imeza #',
            'cash': 'Kwishura mu ntoki',
            'order': 'OHEREZA KOMANDE',
            'success': 'Murakoze. Komande yanyu twayakiriye.'
        }
    };

    let cart = [];
    let total = 0;
    let currentLang = 'en';

    function changeLang(lang) {
        currentLang = lang;
        const d = langData[lang];
        document.getElementById('ui-title').innerText = d.title;
        document.getElementById('menuSearch').placeholder = d.search;
        document.getElementById('ui-food-head').innerText = d.food;
        document.getElementById('ui-drink-head').innerText = d.drinks;
        document.getElementById('ui-order-btn').innerText = d.order;
        document.getElementById('table-no').placeholder = d.table;
        document.querySelectorAll('.ui-add-btn').forEach(btn => { if(!btn.disabled) btn.innerText = d.add; });
        document.querySelectorAll('.ui-sold-text').forEach(el => el.innerText = d.sold);
        document.querySelectorAll('.ui-items').forEach(el => el.innerText = d.items);
        document.querySelectorAll('.ui-total').forEach(el => el.innerText = d.total);
        document.querySelector('.ui-cash').innerText = d.cash;.
    }

    function filterMenu() {
        let input = document.getElementById('menuSearch').value.toLowerCase();
        let items = document.getElementsByClassName('item-card');
        for (let i = 0; i < items.length; i++) {
            let itemName = items[i].getAttribute('data-name');
            items[i].classList.toggle('hidden', !itemName.includes(input));
        }
    }

    function addToCart(n, p) {
        cart.push({name: n, price: p});
        updateUI(p);
    }

    function addToCartWithTemp(id, name, price) {
        let temp = document.getElementById('temp-' + id).value;
        let fullName = name + " (" + temp + ")";
        cart.push({name: fullName, price: price});
        updateUI(price);
    }

    function updateUI(p) {
        total += p;
        document.getElementById('item-count').innerText = cart.length;
        document.getElementById('total-val').innerText = total.toLocaleString();
    }

    function toggleMomo(val) { 
        document.getElementById('momo-num').style.display = (val=='MoMo') ? 'block' : 'none'; 
    }

    function sendOrder() {
        const table = document.getElementById('table-no').value;
        if(!table || cart.length === 0) return alert("Please select items and a table number.");
        
        fetch('process_order.php', {
            method: 'POST',
            body: JSON.stringify({ 
                table, 
                total, 
                method: document.getElementById('pay-method').value, 
                phone: document.getElementById('momo-num').value, 
                items: cart 
            })
        }).then(() => { 
            alert(langData[currentLang].success); 
            location.reload(); 
        });
    }
</script>


</body>
</html>