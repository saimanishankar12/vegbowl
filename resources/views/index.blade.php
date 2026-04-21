<!DOCTYPE html>
<html>
<head>
    <title>Menu Selection</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .category {
            margin-bottom: 20px;
            padding: 10px;
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>

<h1>Menu Selection</h1>

@if(session('error'))
    <p style="color:red;">{{ session('error') }}</p>
@endif

<form method="POST" action="{{ route('menu.select') }}">
    @csrf

    <label>Week:</label>
    <input type="number" name="week" value="{{ $week }}" required>
    <br><br>

    <label>Meal Date:</label>
    <input type="date" name="meal_date" required>
    <br><br>

    @foreach($categories as $category)
        <div class="category">
            <h3>
                {{ $category->name }}
                (Select max {{ $category->max_items }})
            </h3>

            @foreach($category->items as $item)
                <label>
                    <input
                        type="checkbox"
                        name="selections[{{ $category->id }}][]"
                        value="{{ $item->id }}"
                        class="category-{{ $category->id }}"
                        data-max="{{ $category->max_items }}"
                    >
                    {{ $item->name }}
                </label>
                <br>
            @endforeach
        </div>
    @endforeach

    <button type="submit">Proceed to Payment</button>
</form>

<script>
document.querySelectorAll('input[type=checkbox]').forEach(cb => {
    cb.addEventListener('change', function () {
        const categoryClass = this.className;
        const max = parseInt(this.dataset.max);
        const checked = document.querySelectorAll('.' + categoryClass + ':checked');

        if (checked.length > max) {
            alert('You can select only ' + max + ' items in this category');
            this.checked = false;
        }
    });
});
</script>

</body>
</html>
