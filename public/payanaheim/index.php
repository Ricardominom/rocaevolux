
<img src="https://rocatileusa.com/paynow/fulllogo.jpg">
<BR>
<BR>
<BR>
<BR>

Thank you for your business.  Click below to make a payment to Roca Tile Canada's <b> Anaheim </b> branch for a open order. 
<BR>
<BR>
Please enter the proforma invoice number or "Your Reference Number" of your order confirmation in the "Order ID" FIELD.
<BR> 
<BR> 
If you have any difficulty, please contact your Customer Service Representative. <b> Do not email a credit card authorization form, this is no longer needed. </b>
<BR>
<BR>

<div id="checkout_button">Check Out</div>
<script
src="https://secure.nmi.com/token/CollectCheckout.js"
data-checkout-key="checkout_public_4jrcj7F8m4rDX8u9XC84xP7h4S22zs3S"
></script>
<script>
window.addEventListener('DOMContentLoaded', function(e) {
document.getElementById('checkout_button').addEventListener('click', function(e) {
CollectCheckout.redirectToCheckout({
type: "sale",
lineItems: [
{
lineItemType: "customPayment",
description: "Enter Payment Amount",
currency: "USD"
},
],
successUrl: "https://www.rocatileusa.com/paynow/success.html",
cancelUrl: "https://www.rocatileusa.com/paynow/cancel.html",
receipt: {
showReceipt: true,
redirectToSuccessUrl: true,
sendToCustomer: true,
},
useKount: false,
paymentMethods: [
{
type: "creditCard",
use3DSecure: false,
},
],
fields: [
{
field: "order_id",
required: true,
},
],
}).then((error) => {
console.log(error);
});
});
});
</script>
<style>
#checkout_button {
display: inline-block;
font-family: sans-serif;
font-size: 20px;
background-color: #0BD992;
color: white;
border-radius: 4px;
padding: 14px 28px;
}
#checkout_button:hover {
cursor: pointer;
}
</style>