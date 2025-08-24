<form action="{{ route('cart.add') }}" method="POST" style="max-width:420px;">
  @csrf

  <label for="product_id">Kies een product:</label>
  <select name="product_id" id="product_id" required>
    @foreach($products as $product)
      <option value="{{ $product->id }}">{{ $product->name }} — €{{ number_format($product->price,2,',','.') }}</option>
    @endforeach
  </select>

  <div style="display:flex; gap:.5rem; margin-top:.75rem;">
    <input type="text" name="size" placeholder="Maat (optioneel)" />
    <input type="text" name="color" placeholder="Kleur (optioneel)" />
  </div>

  <label for="quantity" style="margin-top:.75rem;">Aantal:</label>
  <input type="number" id="quantity" name="quantity" min="1" value="1" required>

  <button type="submit" style="margin-top:1rem;">Toevoegen aan winkelwagen</button>
</form>
