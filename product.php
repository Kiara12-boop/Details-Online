<?php

$kode = trim($_GET['kode'] ?? 'test1');
$product = ['kode' => 'set 1', 'nama' => 'Siku Tangga Kayu', 'type' => 'Wood', 'panjang_lebar' => '290cm x 2cm x 2cm', 'harga' => 30000];

$activePage = 'store';
$pageTitle  = $product
    ? 'Store / ' . ucfirst((string) $product['type']) . ' / ' . $product['kode']
    : 'Produk Tidak Ditemukan';

include 'includes/frame.php';
?>

<style>
  .gallery-strip {
    display: flex;
    overflow-x: auto;
    padding-bottom: 6px;
    position: relative;
  }

  .gallery-strip .image-wrapper {
    flex: 0 0 calc(33.333% - 11px);
    min-width: 220px;
  }

  .gallery-next-btn {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background-color: #ffffff;
    border: 2px solid #222222;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    color: #000000;
    cursor: pointer;
    z-index: 5;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
  }

  .spec-table td {
    padding: 3px 10px 3px 0;
    vertical-align: top;
    font-size: 25px;
  }

  .spec-label { white-space: nowrap; }
  .spec-colon { width: 14px; text-align: center; }

  .btn-action-pill {
    width: 170px;
    background-color: #c7cfd6;
    color: #000000;
    border: none;
    border-radius: 999px;
    padding: 10px 20px;
    font-size: 1.15rem;
    font-weight: 500;
  }

  .btn-action-pill:hover {
    background-color: #b4bec7;
    color: #000000;
  }

  .consult-pill {
    background-color: #d7dee4;
    border-radius: 999px;
    padding: 10px 34px;
    font-size: 1.35rem;
    font-weight: 500;
    color: #000000;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }

  .consult-logo-circle {
    width: 46px;
    height: 46px;
    border-radius: 50%;
    background-color: #c7cfd6;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.95rem;
    color: #222222;
    flex-shrink: 0;
  }

  @media (max-width: 767.98px) {
    .btn-action-pill { width: 145px; font-size: 1rem; }
  }
</style>

<main class="container-fluid px-3 px-md-4 py-4">
  <?php if (!$product): ?>
    <div class="py-5 text-center">
      <h2 class="fw-bold fs-3 mb-2">Produk Tidak Ditemukan</h2>
      <p class="text-muted mb-4">
        <?= htmlspecialchars($dbError ?? "Produk dengan kode '$kode' belum tersedia di database.") ?>
      </p>
      <a href="store.php" class="btn-wire">Kembali ke Store</a>
    </div>
  <?php else: ?>
    <h2 class="fw-bold fs-2 mb-3"><?= htmlspecialchars($product['nama']) ?></h2>
    <div class="position-relative mb-3">
      <div id="productGallery" class="gallery-strip">
        <div class="image-wrapper py-2">
          <img src="http://localhost/works/dets/img/stuff/siku.jpg" alt="picture">  
        </div>
        <div class="image-wrapper py-2">
          <img src="http://localhost/works/dets/img/stuff/Yajo.jpg" alt="picture">  
        </div>
        <div class="image-wrapper py-2">
          <img src="http://localhost/works/dets/img/stuff/Yajo1.jpg" alt="picture">  
        </div>
        <div class="image-wrapper py-2">
          <img src="http://localhost/works/dets/img/stuff/Yajo2.jpg" alt="picture">  
        </div>
        <div class="image-wrapper py-2">
          <img src="http://localhost/works/dets/img/stuff/Yajo3.jpg" alt="picture">  
        </div>
      </div>
      <button type="button" id="nextSlideBtn" class="gallery-next-btn" aria-label="Geser gambar">
        <i class="bi bi-arrow-right"></i>
      </button>
    </div>

    <div class="row gy-3 align-items-start mb-4">
      <div class="col-12 col-md-5 col-lg-4">
        <h3 class="fs-3 fw-normal mb-2">Details:</h3>
        <table class="spec-table">
          <tr>
            <td class="spec-label">Panjang x Lebar:</td>
            <td class="spec-colon">:</td>
            <td><?= htmlspecialchars(($product['panjang_lebar']))?></td>
          </tr>
          <tr>
            <td class="spec-label">Tinggi</td>
            <td class="spec-colon">:</td>
            <td>290 cm</td>
          </tr>
          <tr>
            <td class="spec-label">Berat</td>
            <td class="spec-colon">:</td>
            <td>3 Kg</td>
          </tr>
          <tr>
            <td class="spec-label">Tebal</td>
            <td class="spec-colon">:</td>
            <td>2 mm</td>
          </tr>
          <tr>
            <td class="spec-label">Attribute</td>
            <td class="spec-colon">:</td>
            <td>Terbuat dari PVC, dilapisi cover pola kayu yang boleh dikostumisasi.</td>
          </tr>
        </table>
      </div>

      <div class="col-12 col-md-3 col-lg-3 pt-md-4">
        <table class="spec-table">
          <tr>
            <td class="spec-label">Kode</td>
            <td class="spec-colon">:</td>
            <td><?= htmlspecialchars($product['kode']) ?></td>
          </tr>
          <tr>
            <td class="spec-label">Bahan</td>
            <td class="spec-colon">:</td>
            <td>
              <ul class="list-unstyled mb-0">
                PVC, Serat Kayu
              </ul>
            </td>
          </tr>
        </table>
      </div>

      <div class="col-12 col-md-4 col-lg-5 d-flex flex-column align-items-md-end">
        <div class="fs-3 mb-3">
          Harga: <span class="ms-2">Rp. <?= number_format((int) $product['harga'], 0, ',', '.') ?></span>
        </div>
        <div class="d-flex flex-column align-items-center gap-2" style="width: 170px;">
          <button type="button" id="buyNowBtn" class="btn btn-action-pill">Buy now</button>
          <span class="text-muted small">atau</span>
          <button type="button" id="saveLaterBtn" class="btn btn-action-pill">Nanti dulu</button>
        </div>
      </div>
    </div>

    <section class="mb-5">
      <h3 class="fs-3 fw-normal mb-2">Deskripsi:</h3>
      <div class="fs-4">
        Deskripsi is here,<br>
        Berbentuk paragraf,<br>
        Ini seharusnya 3 baris.
      </div>
    </section>

    <section class="text-center pb-3">
      <h3 class="fw-bold fs-2 mb-2">Masih ada Pertanyaan?</h3>
      <div class="fs-4 mb-3">Bisa langsung konsultasi ke nomor ini :</div>
      <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap">
        <a href="https://wa.me/c/6283829829897" class="consult-pill">Click here to ask</a>
        <span class="consult-logo-circle">:D</span>
      </div>
    </section>
  <?php endif; ?>
</main>

<script>
  const gallery = document.getElementById("productGallery");
  const nextSlideBtn = document.getElementById("nextSlideBtn");

  if (gallery && nextSlideBtn) {
    nextSlideBtn.addEventListener("click", () => {
      gallery.scrollBy({ left: 260, behavior: "smooth" });
    });
  }

  document.getElementById("buyNowBtn")?.addEventListener("click", () => {
    window.location.href = "includes/checkout.php?kode=<?= urlencode($product['kode'] ?? '') ?>";
  });

  document.getElementById("saveLaterBtn")?.addEventListener("click", () => {
    window.location.href = "orders.php";
  });
</script>

<?php include 'includes/foot.php'; ?>