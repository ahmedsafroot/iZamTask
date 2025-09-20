<p>Attention,</p>

<p>The following item has low stock in warehouse <strong>{{ $stock->warehouse->name }}</strong>:</p>

<ul>
    <li>Item: {{ $stock->inventoryItem->name }} (SKU: {{ $stock->inventoryItem->sku }})</li>
    <li>Quantity: {{ $stock->quantity }}</li>
    <li>Threshold: {{ $threshold }}</li>
</ul>

<p>Please restock as soon as possible.</p>
