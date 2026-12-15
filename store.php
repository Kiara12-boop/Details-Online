<?php
session_start();

$activePage   = 'store';
$pageTitle    = 'Store';
$categorySlug = trim($_GET['kategori'] ?? '');

switch ($categorySlug) {
  case 'wall-panel' :
    $categories = [
      'WPC',
      'Wallboard',
      'Wall-marble',
      'Other'
    ];

      $products = [
      ['kode' => 'set 1', 'nama' => 'WPC catalog', 'type' => 'WPC', 'panjang_lebar' => 'cm x cm', 'harga' => 200000, 'Image' => 'http://localhost/works/dets/img/stuff/a.jpg'],
      ['kode' => 'set 2', 'nama' => 'Wallboards set', 'type' => 'Wallboard', 'panjang_lebar' => 'cm x cm', 'harga' => 340000, 'Image' => 'http://localhost/works/dets/img/stuff/Yajo3.jpg'],
      ['kode' => 'set 3', 'nama' => 'Wall-marble catalog', 'type' => 'Wall-marble', 'panjang_lebar' => 'cm x cm', 'harga' => 150000, 'Image' => 'http://localhost/works/dets/img/stuff/Yajo4.jpg'],
      ['kode' => 'set 4', 'nama' => 'Other', 'type' => 'Other', 'panjang_lebar' => 'cm x cm', 'harga' => 222333, 'Image' => 'http://localhost/works/dets/img/the_qr.png']
    ];

    break;

  case 'acc' :
    $categories = [
      'Wood',
      'Small',
      'Molding',
      'Other'
    ];

      $products = [
      ['kode' => 'set 1', 'nama' => 'Siku Tangga Kayu', 'type' => 'Wood', 'panjang_lebar' => '290cm x 2cm x 2cm', 'harga' => 30000, 'Image' => 'http://localhost/works/dets/img/stuff/siku.jpg'],
      ['kode' => 'set 2', 'nama' => 'Siku Besi', 'type' => 'Small', 'panjang_lebar' => '300cm x 2cm x 3cm', 'harga' => 340000, 'Image' => 'http://localhost/works/dets/img/stuff/siku.jpg'],
      ['kode' => 'set 3', 'nama' => 'Molding Lis', 'type' => 'Molding', 'panjang_lebar' => '290cm x 3cm x 6cm', 'harga' => 150000, 'Image' => 'http://localhost/works/dets/img/stuff/weld.jpeg'],
      ['kode' => 'set 4', 'nama' => 'Welding Rod', 'type' => 'Other', 'panjang_lebar' => '180cm x 1cm', 'harga' => 222333, 'Image' => 'http://localhost/works/dets/img/stuff/weld.jpeg']
    ];

    break;

  case 'Lainnya':
    $categories = [
      'Lem',
      'Brackets',
      'Foam roll',
      'Other'
    ];

      $products = [
      ['kode' => 'vinyl1', 'nama' => 'Vinyl boxes', 'type' => 'Vinyl Plank', 'panjang_lebar' => 'cm x cm', 'harga' => 200000],
      ['kode' => 'brackets', 'nama' => 'Wall Brackets', 'type' => 'Brackets', 'panjang_lebar' => '5cm x 10cm', 'harga' => 1000, 'Image' => 'http://localhost/works/dets/img/stuff/bracket.jpeg'],
      ['kode' => 'parq1', 'nama' => 'Parquet set 1', 'type' => 'Parquet Kayu', 'panjang_lebar' => 'cm x cm', 'harga' => 150000],
      ['kode' => 'deck1', 'nama' => 'Decking - 1', 'type' => 'WPC Decking', 'panjang_lebar' => 'cm x cm', 'harga' => 222333]
    ];

    break;
  
  case 'flooring':
      $categories = [
      'Vinyl Plank',
      'SPC Flooring',
      'Parquet Kayu',
      'WPC Decking',
      'Laminate',
      'Floor tiles',
      'Carpet Tile',
      'Rubber Mat',
      'Epoxy Floor',
      'Aksesoris'];

      $products = [
      ['kode' => 'vinyl1', 'nama' => 'Vinyl boxes', 'type' => 'Vinyl Plank', 'panjang_lebar' => 'cm x cm', 'harga' => 200000],
      ['kode' => 'spc1', 'nama' => 'SPC boxes type 1', 'type' => 'SPC Flooring', 'panjang_lebar' => 'cm x cm', 'harga' => 340000],
      ['kode' => 'parq1', 'nama' => 'Parquet set 1', 'type' => 'Parquet Kayu', 'panjang_lebar' => 'cm x cm', 'harga' => 150000],
      ['kode' => 'deck1', 'nama' => 'Decking - 1', 'type' => 'WPC Decking', 'panjang_lebar' => 'cm x cm', 'harga' => 222333]
    ];

    break;
  
  default:
  $categories = [
    'Flooring',
    'Aksesoris',
    'Wallpanel',
    'Lainnya'
  ];

  $products = [      
      ['kode' => 'set 1', 'nama' => 'WPC catalog', 'type' => 'WPC', 'panjang_lebar' => '25cm x 120cm', 'harga' => 200000, 'Image' => 'http://localhost/works/dets/img/stuff/a.jpg'],
      ['kode' => 'set 2', 'nama' => 'Wallboards set', 'type' => 'Wallboard', 'panjang_lebar' => '120cm x 243cm', 'harga' => 340000, 'Image' => 'http://localhost/works/dets/img/stuff/Yajo3.jpg'],
      ['kode' => 'set 3', 'nama' => 'Wall-marble catalog', 'type' => 'Wall-marble', 'panjang_lebar' => '120cm x 290cm', 'harga' => 150000, 'Image' => 'http://localhost/works/dets/img/stuff/Yajo4.jpg'],
      ['kode' => 'set 4', 'nama' => 'Other', 'type' => 'Other', 'panjang_lebar' => '12cm x 12cm', 'harga' => 222333, 'Image' => 'http://localhost/works/dets/img/the_qr.png'],
      ['kode' => 'set 1', 'nama' => 'Siku Tangga Kayu', 'type' => 'Wood', 'panjang_lebar' => '290cm x 2cm x 2cm', 'harga' => 30000, 'Image' => 'http://localhost/works/dets/img/stuff/siku.jpg'],
      ['kode' => 'set 2', 'nama' => 'Siku Besi', 'type' => 'Small', 'panjang_lebar' => '300cm x 2cm x 3cm', 'harga' => 340000, 'Image' => 'http://localhost/works/dets/img/stuff/siku.jpg'],
      ['kode' => 'set 3', 'nama' => 'Molding Lis', 'type' => 'Molding', 'panjang_lebar' => '290cm x 3cm x 6cm', 'harga' => 150000, 'Image' => 'http://localhost/works/dets/img/stuff/weld.jpeg'],
      ['kode' => 'set 4', 'nama' => 'Welding Rod', 'type' => 'Other', 'panjang_lebar' => '180cm x 1cm', 'harga' => 222333, 'Image' => 'http://localhost/works/dets/img/stuff/weld.jpeg'],
      ['kode' => 'vinyl1', 'nama' => 'Vinyl boxes', 'type' => 'Vinyl Plank', 'panjang_lebar' => 'cm x cm', 'harga' => 200000],
      ['kode' => 'brackets', 'nama' => 'Wall Brackets', 'type' => 'Brackets', 'panjang_lebar' => '5cm x 10cm', 'harga' => 1000, 'Image' => 'http://localhost/works/dets/img/stuff/bracket.jpeg'],
      ['kode' => 'parq1', 'nama' => 'Parquet set 1', 'type' => 'Parquet Kayu', 'panjang_lebar' => '10cm x 15cm', 'harga' => 150000],
      ['kode' => 'deck1', 'nama' => 'Decking - 1', 'type' => 'WPC Decking', 'panjang_lebar' => '20cm x 20cm', 'harga' => 222333],
      ['kode' => 'vinyl1', 'nama' => 'Vinyl boxes', 'type' => 'Vinyl Plank', 'panjang_lebar' => '29cm x 29cm', 'harga' => 200000],
      ['kode' => 'spc1', 'nama' => 'SPC boxes type 1', 'type' => 'SPC Flooring', 'panjang_lebar' => '14cm x 19cm', 'harga' => 340000],
      ['kode' => 'parq1', 'nama' => 'Parquet set 1', 'type' => 'Parquet Kayu', 'panjang_lebar' => '30cm x 13cm', 'harga' => 150000],
      ['kode' => 'deck1', 'nama' => 'Decking - 1', 'type' => 'WPC Decking', 'panjang_lebar' => '25cm x 25cm', 'harga' => 222333],
  ];
  break;
}

include 'includes/frame.php';
?>

<style>
  .browse-toolbar {
    padding: 18px 28px 10px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .filter-btn {
    background: transparent;
    border: none;
    font-size: 1.85rem;
    color: #6e3a07;
    line-height: 1;
    cursor: pointer;
    padding: 4px;
  }

  .filter-btn:hover {
    color: rgba(0, 0, 0, 0.56);
  }

  .product-title {
    font-size: 1.35rem;
    font-weight: 600;
    margin-top: 10px;
    margin-bottom: 4px;
  }

  .product-meta {
    font-size: 1rem;
    line-height: 1.4;
    color: #111111;
  }

  .product-type-badge {
    display: inline-block;
    font-size: 0.85rem;
    background-color: #e9eef2;
    padding: 2px 8px;
    border-radius: 6px;
    margin-bottom: 4px;
  }

  .filter-popover {
    display: none;
    position: absolute;
    top: 122px;
    right: 24px;
    width: 360px;
    max-width: calc(100% - 32px);
    background-color: #f9be6a;
    border: 2px solid #000000;
    padding: 18px 20px;
    z-index: 20;
  }

  .filter-popover.show {
    display: block;
  }

  .filter-section-title {
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 10px;
  }

  .custom-square-check,
  .custom-radio-lg {
    width: 20px;
    height: 20px;
    accent-color: #2b6cb0;
    cursor: pointer;
    flex-shrink: 0;
  }

  @media (max-width: 767.98px) {
    .browse-toolbar {
      padding-left: 14px;
      padding-right: 14px;
    }
  }
</style>

<div class="browse-toolbar">
  <h2 class="fw-bold fs-3 m-0">All Types</h2>
  <button type="button" id="toggleFilterBtn" class="filter-btn" aria-label="Filter dan Sort">
    <i class="bi bi-funnel-fill"></i>
  </button>
</div>

<div id="filterPanel" class="filter-popover">
  <div class="d-flex justify-content-between align-items-center mb-2">
    <div class="filter-section-title m-0">Filter:</div>
    <button type="button" id="resetFilterBtn" class="btn btn-sm btn-outline-dark py-0 px-2">Reset</button>
  </div>

  <div class="row g-2 mb-3">
    <?php foreach ($categories as $cat): ?>
      <div class="col-6">
        <label class="d-flex align-items-center gap-2 small">
          <input
            type="checkbox"
            class="custom-square-check category-checkbox"
            value="<?= htmlspecialchars($cat) ?>"
          >
          <span><?= htmlspecialchars($cat) ?></span>
        </label>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="filter-section-title">Sort:</div>
  <div class="d-flex flex-column gap-2">
    <label class="d-flex align-items-center gap-2">
      <input type="radio" name="sortOption" value="az" class="custom-radio-lg" checked> A - Z
    </label>
    <label class="d-flex align-items-center gap-2">
      <input type="radio" name="sortOption" value="za" class="custom-radio-lg"> Z - A
    </label>
    <label class="d-flex align-items-center gap-2">
      <input type="radio" name="sortOption" value="price-asc" class="custom-radio-lg"> Low - High Priced
    </label>
    <label class="d-flex align-items-center gap-2">
      <input type="radio" name="sortOption" value="price-desc" class="custom-radio-lg"> High - Low Priced
    </label>
  </div>
</div>

<main class="container-fluid px-3 px-md-4 pb-5">
  <div id="productGrid" class="row g-4">
    <?php foreach ($products as $item): ?>
      <?php
        $itemType   = (string) ($item['type'] ?? $item['attr_info'] ?? 'Vinyl Plank');
        $itemUkuran = (string) ($item['panjang_lebar'] ?? 'cm x cm');
        $itemImg    = (string) ($item['Image'] ?? 'http://localhost/works/dets/img/logo.png');
      ?>
      <div
        class="col-12 col-md-4 product-item"
        data-type="<?= htmlspecialchars($itemType) ?>"
        data-name="<?= htmlspecialchars($item['nama']) ?>"
        data-price="<?= (int) $item['harga'] ?>"
      >
        <div class="image-wrapper">
          <img src="<?= htmlspecialchars($itemImg) ?>" alt="<?= htmlspecialchars($item['nama']) ?>">
        </div>

        <a href="product.php?kode=<?= urlencode($item['kode']) ?>" class="text-decoration-none text-dark d-block">
          <div class="product-title"><?= htmlspecialchars($item['nama']) ?></div>
          <span class="product-type-badge"><?= htmlspecialchars($itemType) ?></span>
          <div class="product-meta">
            <div><?= htmlspecialchars($itemUkuran) ?></div>
            <div>Motif tersedia: 10</div>
            <div>In Stock: 1234</div>
            <div class="fw-semibold mt-1">Rp. <?= number_format((int) $item['harga'], 0, ',', '.') ?></div>
          </div>
        </a>
      </div>
    <?php endforeach; ?>
  </div>

  <div id="emptyState" class="text-center py-5 d-none">
    <p class="fs-5 text-muted mb-2">Tidak ada produk yang cocok dengan tipe barang yang dipilih.</p>
    <button type="button" id="emptyResetBtn" class="btn-wire">Tampilkan Semua Produk</button>
  </div>
</main>

<script>
  const toggleFilterBtn = document.getElementById("toggleFilterBtn");
  const filterPanel = document.getElementById("filterPanel");
  const categoryCheckboxes = document.querySelectorAll(".category-checkbox");
  const sortRadios = document.querySelectorAll('input[name="sortOption"]');
  const productGrid = document.getElementById("productGrid");
  const productItems = Array.from(document.querySelectorAll(".product-item"));
  const emptyState = document.getElementById("emptyState");
  const resetFilterBtn = document.getElementById("resetFilterBtn");
  const emptyResetBtn = document.getElementById("emptyResetBtn");

  toggleFilterBtn.addEventListener("click", (e) => {
    e.stopPropagation();
    filterPanel.classList.toggle("show");
  });

  document.addEventListener("click", (e) => {
    if (!filterPanel.contains(e.target) && !toggleFilterBtn.contains(e.target)) {
      filterPanel.classList.remove("show");
    }
  });

  function applyFilterAndSort() {
    const selectedTypes = Array.from(categoryCheckboxes)
      .filter((cb) => cb.checked)
      .map((cb) => cb.value);

    const activeSort = document.querySelector('input[name="sortOption"]:checked')?.value || "az";

    const sortedItems = [...productItems].sort((a, b) => {
      const nameA = a.dataset.name.toLowerCase();
      const nameB = b.dataset.name.toLowerCase();
      const priceA = Number(a.dataset.price);
      const priceB = Number(b.dataset.price);

      if (activeSort === "az") return nameA.localeCompare(nameB);
      if (activeSort === "za") return nameB.localeCompare(nameA);
      if (activeSort === "price-asc") return priceA - priceB;
      if (activeSort === "price-desc") return priceB - priceA;
      return 0;
    });

    let visibleCount = 0;

    sortedItems.forEach((item) => {
      productGrid.appendChild(item);
      const matchesType = selectedTypes.length === 0 || selectedTypes.includes(item.dataset.type);

      if (matchesType) {
        item.classList.remove("d-none");
        visibleCount++;
      } else {
        item.classList.add("d-none");
      }
    });

    emptyState.classList.toggle("d-none", visibleCount > 0);
  }

  function resetFilters() {
    categoryCheckboxes.forEach((cb) => {
      cb.checked = false;
    });
    applyFilterAndSort();
  }

  categoryCheckboxes.forEach((cb) => cb.addEventListener("change", applyFilterAndSort));
  sortRadios.forEach((radio) => radio.addEventListener("change", applyFilterAndSort));
  resetFilterBtn.addEventListener("click", resetFilters);
  emptyResetBtn.addEventListener("click", resetFilters);
</script>

<?php include 'includes/foot.php'; ?>