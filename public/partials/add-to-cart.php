<form action="/cart.php" method="post">
    <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
    <input type="hidden" name="action" value="add">
    <input type="hidden" name="id" value="<?= h($id) ?>">
    <button class="hc-btn hc-btn--lime">Add to cart</button>
</form>
