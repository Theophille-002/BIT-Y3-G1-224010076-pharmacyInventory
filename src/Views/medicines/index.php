
<div class="page-heading">
    <div>
        <div class="eyebrow">Inventory</div>
        <h1>Medicines</h1>
        <p class="muted">Track medicine details, stock levels, suppliers and expiry dates.</p>
    </div>

    <?php if (\App\Support\Auth::isAdmin()): ?>
        <a class="btn primary" href="index.php?route=medicine-form">＋ Add medicine</a>
    <?php endif; ?>
</div>

<section class="panel">

    <label class="live-search-label">
        Quick live search
        <input
            type="search"
            id="medicineLiveSearch"
            placeholder="Search medicine, category or supplier..."
            autocomplete="off"
        >
    </label>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Medicine</th>
                    <th>Category</th>
                    <th>Unit price</th>
                    <th>Stock</th>
                    <th>Expiry</th>
                    <th>Supplier</th>

                    <?php if (\App\Support\Auth::isAdmin()): ?>
                        <th>Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($medicines as $m): ?>
                    <tr class="medicine-row">
                        <td><strong><?= e($m['name']) ?></strong></td>
                        <td><?= e($m['category']) ?></td>
                        <td><?= number_format((float)$m['unit_price'], 2) ?></td>
                        <td><?= (int)$m['stock_qty'] ?></td>
                        <td><?= e($m['expiry_date'] ?: '—') ?></td>
                        <td><?= e($m['supplier_name'] ?: '—') ?></td>

                        <?php if (\App\Support\Auth::isAdmin()): ?>
                            <td class="actions">
                                <a href="index.php?route=medicine-form&id=<?= (int)$m['medicine_id'] ?>">Edit</a>

                                <form
                                    method="post"
                                    action="index.php?route=medicine-delete"
                                    data-confirm="Delete this medicine? Sales history may prevent deletion."
                                >
                                    <input
                                        type="hidden"
                                        name="_csrf"
                                        value="<?= e(\App\Support\Csrf::token()) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int)$m['medicine_id'] ?>"
                                    >

                                    <button class="text-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>

                <tr id="noMedicinesFound" hidden>
                    <td colspan="<?= \App\Support\Auth::isAdmin() ? 7 : 6 ?>" class="empty">
                        No medicines found.
                    </td>
                </tr>

            </tbody>
        </table>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('medicineLiveSearch');
    const medicineRows = document.querySelectorAll('.medicine-row');
    const emptyMessage = document.getElementById('noMedicinesFound');

    if (!searchInput) {
        return;
    }

    searchInput.addEventListener('input', function () {

        const searchValue = searchInput.value.trim().toLowerCase();

        let visibleCount = 0;

        medicineRows.forEach(function (row) {

            const medicineName = row.cells[0].textContent.toLowerCase();
            const category = row.cells[1].textContent.toLowerCase();
            const supplier = row.cells[5].textContent.toLowerCase();

            const matches =
                medicineName.includes(searchValue) ||
                category.includes(searchValue) ||
                supplier.includes(searchValue);

            row.hidden = !matches;

            if (matches) {
                visibleCount++;
            }

        });

        emptyMessage.hidden = visibleCount > 0;

    });

});
</script>
