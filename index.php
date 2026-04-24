<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxe Table - Complete Your Selection</title>
    <style>
        :root {
            --primary-gold: #c5a059;
            --dark-bg: #0a0e14;
            --glass-bg: rgba(255, 255, 255, 0.05);
            --border-color: rgba(197, 160, 89, 0.3);
        }

        body {
            background-color: var(--dark-bg);
            color: white;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 40px;
        }

        .header-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 50px;
        }

        .logo { color: var(--primary-gold); font-size: 1.2rem; letter-spacing: 2px; }

        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-size: 0.9rem;
        }

        .main-container {
            display: flex;
            gap: 30px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .selection-section { flex: 2; }
        .review-section { flex: 1; }

        h2 { font-weight: 500; margin-bottom: 30px; }

        /* Order Item Card */
        .order-card {
            background: var(--glass-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 20px;
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .item-img {
            width: 60px;
            height: 60px;
            background: #1a1a1a;
            border-radius: 8px;
            margin-right: 15px;
            object-fit: cover;
        }

        /* Form Styling */
        .customer-details {
            background: var(--glass-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 30px;
        }

        .input-group { margin-bottom: 15px; }

        input, textarea {
            width: 100%;
            background: transparent;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 12px;
            color: white;
            box-sizing: border-box;
            outline: none;
        }

        input::placeholder, textarea::placeholder { color: #666; }

        /* Order Review Box */
        .review-box {
            background: var(--glass-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 25px;
        }

        .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            color: #ccc;
        }

        .total-row {
            border-top: 1px solid var(--primary-gold);
            padding-top: 15px;
            color: var(--primary-gold);
            font-weight: bold;
        }

        .confirm-btn {
            width: 100%;
            background: var(--primary-gold);
            border: none;
            padding: 12px;
            border-radius: 5px;
            color: #000;
            font-weight: bold;
            margin-top: 20px;
            cursor: pointer;
        }

    </style>
</head>
<body>

    <div class="header-nav">
        <div class="logo">LUXE TABLE</div>
        <div class="nav-links">
            <a href="#">Home</a> <a href="#">Menu</a> <a href="#">About</a> 
            <a href="#">Contact</a> <a href="#">Order</a>
        </div>
    </div>

    <form action="save_order.php" method="POST">
        <div class="main-container">
            
            <div class="selection-section">
                <h2>Complete Your Selection</h2>
                
                <div class="order-card">
                    <img src="https://placeholder.com" class="item-img" alt="Amber Sparkle">
                    <div style="flex-grow: 1;">
                        <div style="display: flex; justify-content: space-between;">
                            <span><strong>Amber Sparkle</strong></span>
                            <span>$20</span>
                        </div>
                        <div style="color: #888; font-size: 0.8rem; margin-top: 5px;">Unit Price: $20</div>
                    </div>
                </div>

                <div class="customer-details">
                    <h3 style="margin-top: 0; font-weight: normal;">Customer Details</h3>
                    <div class="input-group">
                        <input type="text" name="customer_name" placeholder="Your Name" required>
                    </div>
                    <div class="input-group">
                        <input type="text" name="phone_number" placeholder="Phone Number" required>
                    </div>
                    <div class="input-group">
                        <textarea name="address" placeholder="Address" rows="3" required></textarea>
                    </div>
                </div>
            </div>

            <div class="review-section">
                <div class="review-box">
                    <h3>Order Review</h3>
                    <div class="row"><span>Subtotal</span><span>$20</span></div>
                    <div class="row"><span>Delivery</span><span>$5</span></div>
                    <div class="row total-row"><span>Total</span><span>$25</span></div>
                    
                    <!-- Hidden inputs for backend -->
                    <input type="hidden" name="item_name" value="Amber Sparkle">
                    <input type="hidden" name="total_amount" value="25">
                    
                    <button type="submit" name="submit_order" class="confirm-btn">Confirm Order</button>
                </div>
            </div>

        </div>
    </form>

</body>
</html>
