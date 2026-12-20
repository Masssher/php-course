<h1>Поступившие заказы</h1>
<a href="/admin">К управлению</a>
<?php $empty = true; foreach (Eshop::getOrders() as $order): $empty = false; ?>
<article class="order">
    <h2>№ <?= e(strtoupper(substr($order->id, 0, 8))) ?> · <?= e($order->created) ?></h2>
    <p><?= e($order->customer) ?> · <?= e($order->email) ?> · <?= e($order->phone) ?></p>
    <p><?= e($order->address) ?></p>
    <div class="scroll"><table>
        <thead><tr><th>Книга</th><th>Автор</th><th>Год</th><th>Цена</th><th>Кол-во</th></tr></thead>
        <tbody>
        <?php foreach ($order->items as $book): ?>
        <tr><td><?= e($book->title) ?></td><td><?= e($book->author) ?></td>
            <td><?= $book->pubyear ?></td><td><?= money((int)round((float)$book->price*100)) ?></td>
            <td><?= $book->quantity ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <b>Итого <?= money(total($order->items)) ?></b>
</article>
<?php endforeach; if ($empty): ?><p>Заказов пока нет.</p><?php endif; ?>
