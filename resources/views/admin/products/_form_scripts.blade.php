<script>
    let variantIndex = {{ $product && $product->has_variants ? $product->variants->count() : 0 }};

    function toggleVariants(checked) {
        document.getElementById('variants-block').classList.toggle('hidden', !checked);
        document.getElementById('simple-stock-block').classList.toggle('hidden', checked);
    }

    function addVariantRow() {
        const tbody = document.getElementById('variants-tbody');
        const row = document.createElement('tr');
        row.className = 'variant-row border-t';
        row.innerHTML = `
            <td class="p-2"><input type="text" name="variants[${variantIndex}][size]" class="w-full border-gray-300 rounded-md text-sm" placeholder="ex: M"></td>
            <td class="p-2"><input type="text" name="variants[${variantIndex}][color]" class="w-full border-gray-300 rounded-md text-sm" placeholder="ex: Rouge"></td>
            <td class="p-2"><input type="number" name="variants[${variantIndex}][price_override]" min="0" class="w-full border-gray-300 rounded-md text-sm"></td>
            <td class="p-2"><input type="number" name="variants[${variantIndex}][stock]" min="0" required value="0" class="w-full border-gray-300 rounded-md text-sm"></td>
            <td class="p-2 text-center"><input type="checkbox" name="variants[${variantIndex}][is_active]" value="1" checked></td>
            <td class="p-2 text-center"><button type="button" onclick="this.closest('tr').remove()" class="text-red-600 text-xs">Retirer</button></td>
        `;
        tbody.appendChild(row);
        variantIndex++;
    }

    // État initial au chargement de la page (utile en édition)
    document.addEventListener('DOMContentLoaded', function () {
        const checkbox = document.getElementById('has_variants');
        toggleVariants(checkbox.checked);
    });
</script>