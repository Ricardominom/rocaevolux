
<img src="https://rocatileusa.com/paynow/fulllogo.jpg">
<BR>
<BR>
<BR>
<BR>
Thank you for your business. Click below to make a payment for existing invoices. 
<BR>
<BR>
Please enter the invoice numbers you are paying in the "Order ID" field.
<BR> 
<BR> 
<B> This is for accounts with terms. If you are a COD account wishing to make a pre-payment
please use the link provided by your customer service rep. </B>
<BR>
<BR>
To provide additional information on how to apply your payment or if you need assistance please contact our corporate AR department at accounts.receivable@rocatileusa.com . <b> Please do not email credit card payment information. </b>
<BR>
<BR>
<div id="checkout_button">Check Out</div>
<script
src="https://secure.nmi.com/token/CollectCheckout.js"
data-checkout-key="checkout_public_bGG8f22Qxy4V2vJ3FH787yNN75e7P828"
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
