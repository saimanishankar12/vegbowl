
        let addressSaved = false;
        let orderPlaced = false;
        let selectedPayment = "Card";

        const PLATFORM_FEE = 23;
        const DONATION_FEE = 10;


        /* =====================================================
           RECALCULATE CART + ORDER SUMMARY
        ===================================================== */

        function recalculateCart() {
            let subtotal = 0;

            document.querySelectorAll('.shopping-cart-item').forEach(item => {
                const qty = parseInt(item.querySelector('.qty-value')?.innerText || 0);
                const price = parseInt(item.querySelector('.price-top')?.innerText.replace(/\D/g, '') || 0);
                const itemTotal = qty * price;

                item.querySelector('.price-bottom').innerText = `₹${itemTotal}.00`;
                subtotal += itemTotal;
            });

            const total = subtotal > 0 ? subtotal + PLATFORM_FEE + DONATION_FEE : 0;

            document.querySelector('.summary-row .value').innerText = `₹ ${subtotal}`;
            document.querySelector('.summary-row.total .value').innerText = `₹ ${total}`;
        }

        /* =====================================================
           EVENT DELEGATION (BEST PRACTICE)
        ===================================================== */

        document.querySelector('.shopping-cart-items').addEventListener('click', e => {

            const item = e.target.closest('.shopping-cart-item');
            if (!item) return;

            /* INCREASE */

            if (e.target.matches('.qty-btn:last-child')) {
                const qty = item.querySelector('.qty-value');
                qty.innerText = parseInt(qty.innerText) + 0;
                recalculateCart();
            }

            /* DECREASE */

            if (e.target.matches('.qty-btn:first-child')) {
                const qty = item.querySelector('.qty-value');
                if (parseInt(qty.innerText) > 1) {
                    qty.innerText = parseInt(qty.innerText) - 0;
                    recalculateCart();
                }
            }

            /* REMOVE ITEM (DELETE ICON ONLY) */

            if (e.target.matches('img[src*="delete"]')) {
                if (confirm("Remove this item?")) {
                    item.remove();
                    recalculateCart();
                }
            }
        });

        /* =====================================================
           CLEAR CART
        ===================================================== */


        document.querySelector('.clear').addEventListener('click', e => {
            e.preventDefault();

            if (!confirm("Are you sure you want to clear the cart?")) return;

            document.querySelectorAll('.shopping-cart-item').forEach(item => item.remove());

            // Reset states
            orderPlaced = false;

            recalculateCart();
        });



        /* =====================================================
           QUANTITY + REMOVE CONTROLS
        ===================================================== */


        document.querySelectorAll('.shopping-cart-item').forEach(item => {
            const minus = item.querySelector('.qty-btn:first-child');
            const plus = item.querySelector('.qty-btn:last-child');
            const qtyValue = item.querySelector('.qty-value');

            minus.addEventListener('click', () => {
                let qty = parseInt(qtyValue.innerText);
                if (qty > 1) {
                    qtyValue.innerText = qty - 1;
                    recalculateCart();
                }
            });

            plus.addEventListener('click', () => {
                qtyValue.innerText = parseInt(qtyValue.innerText) + 1;
                recalculateCart();
            });

            item.querySelector('.action-btn')?.addEventListener('click', () => {
                if (confirm("Remove this item?")) {
                    item.remove();
                    recalculateCart();
                }
            });
        });

        /* =====================================================
           ADDRESS VALIDATION
        ===================================================== */

        document.querySelector('.save-address').addEventListener('click', () => {

            const f = {
                fn: document.querySelector('input[placeholder="First Name"]'),
                ln: document.querySelector('input[placeholder="Last Name"]'),
                em: document.querySelector('input[type="email"]'),
                ph: document.querySelector('input[placeholder="Phone Number"]'),
                ct: document.querySelector('.city'),
                ad: document.querySelector('.address'),
                zp: document.querySelector('.zipcode')
            };

            for (let key in f) {
                if (!f[key].value.trim()) {
                    f[key].style.border = "2px solid red";
                    alert("Please fill all address fields");
                    return;
                } else f[key].style.border = "";
            }

            if (!/^\S+@\S+\.\S+$/.test(f.em.value))
                return alert("Invalid email");

            if (!/^[0-9]{10}$/.test(f.ph.value))
                return alert("Invalid phone number");

            if (!/^[0-9]{6}$/.test(f.zp.value))
                return alert("Invalid zipcode");

            addressSaved = true;
            alert("Address saved successfully ✅");
        });

        /* =====================================================
           PAYMENT SELECTION
        ===================================================== */

        document.querySelectorAll('.payment-tabs-container button').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.payment-tabs-container button')
                    .forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                selectedPayment = btn.innerText.trim();
            });
        });

        /* =====================================================
           PLACE ORDER
        ===================================================== */

        document.querySelector('.place-order').addEventListener('click', () => {
            if (document.querySelectorAll('.shopping-cart-item').length === 0)
                return alert("Cart is empty");

            if (!addressSaved)
                return alert("Save address first");

            orderPlaced = true;
            alert("Order confirmed ✅");
        });

        /* =====================================================
           FINAL CHECKOUT VALIDATION
        ===================================================== */

        document.querySelector('.checkout').addEventListener('click', () => {

            if (document.querySelectorAll('.shopping-cart-item').length === 0)
                return alert("Cart empty");

            if (!addressSaved)
                return alert("Address not saved");

            if (!orderPlaced)
                return alert("Please click Place Order");

            if (!selectedPayment)
                return alert("Select payment method");

            const total = document.querySelector('.summary-row.total .value').innerText;

            alert(
                "Proceeding to Payment 💳\n\n" +
                "Payment: " + selectedPayment + "\n" +
                "Amount: " + total
            );

            // window.location.href = "payment.html";
        });

        /* =====================================================
           INITIAL LOAD
        ===================================================== */
        recalculateCart();
