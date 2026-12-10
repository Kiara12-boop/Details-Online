<?php
session_start();

$activePage = 'orders';
$pageTitle  = 'Orders';
$username   = $_SESSION['username'] ?? 'Username123';

$orders = [
  [
    'order_id'    => 'Order ID 1',
    'status'      => 'Sedang dikirim',
    'total_harga' => 30.000,
    'items'       => [
      [
        'nama'   => 'Siku Kayu Set 1',
        'kode'   => 'Set_1',
        'jumlah' => 1,
        'harga'  => 30000,
      ]
    ],
    'steps' => [
      ['label' => 'Pembayaran Dikonfirmasi', 'waktu' => '1 Nov 2026, 09:15', 'done' => true],
      ['label' => 'Pesanan Dikemas',         'waktu' => '2 Nov 2026, 14:30', 'done' => true],
      ['label' => 'Sedang Dikirim',          'waktu' => '5 Nov 2026, 08:00', 'done' => true],
      ['label' => 'Sudah Diterima',          'waktu' => 'Estimasi tiba hari ini', 'done' => false]
    ]
  ]
];
function buildOrderSteps(string $status): array
{
    $normalized = strtolower(trim($status));
    $isUnpaid   = str_contains($normalized, 'menunggu') || str_contains($normalized, 'belum');
    $isShipped  = str_contains($normalized, 'kirim') || str_contains($normalized, 'terima');
    $isReceived = str_contains($normalized, 'terima');

    return [
        ['label' => 'Pembayaran Dikonfirmasi', 'done' => !$isUnpaid],
        ['label' => 'Pesanan Dikemas',         'done' => $isShipped || $isReceived],
        ['label' => 'Sedang Dikirim',          'done' => $isShipped || $isReceived],
        ['label' => 'Sudah Diterima',          'done' => $isReceived],
    ];
}

include 'includes/frame.php';
?>

<style>
  .order-card {
    max-width: 860px;
    border-radius: 12px;
    padding: 14px 16px;
    cursor: pointer;
    transition: background-color 0.15s, border-color 0.15s;
    border: 1.5px solid #e2e7ec;
    background-color: #69331c87;
  }

  .order-card:hover {
    background-color: #4a241487;
    border-color: #8a949c;
  }

  .status-pill {
    background-color: #fae8ce;
    border: 2px solid #d5986a;
    border-radius: 10px;
    padding: 4px 16px;
    font-size: 1.15rem;
    color: #000000;
    white-space: nowrap;
  }

  .order-thumb {
    width: 200px;
    max-width: 100%;
    flex-shrink: 0;
  }

  .order-spec td {
    padding: 1px 8px 1px 0;
    font-size: 1rem;
  }

  .order-tracker-box {
    background-color: #ffdec9b7;
    border: 1.5px solid #8d7457;
    border-radius: 10px;
    padding: 16px 20px;
    margin-top: 14px;
  }

  .check-verified {
    color: #1e8801;
    font-size: 2rem;
    line-height: 1;
    flex-shrink: 0;
  }

  .check-pending {
    color: #b8c0c7;
    font-size: 2rem;
    line-height: 1;
    flex-shrink: 0;
  }

  @media (max-width: 575.98px) {
    .order-thumb { width: 130px; }
    .status-pill { font-size: 0.95rem; padding: 4px 10px; }
  }
</style>

<main class="container-fluid px-3 px-md-4 py-4">
  <h2 class="fw-bold fs-2 mb-3">List:</h2>

  <div class="d-flex flex-column gap-4">
    <?php foreach ($orders as $idx => $order): ?>
      <?php $collapseId = 'orderProgress_' . $idx; ?>

      <div
        class="order-card"
        data-bs-toggle="collapse"
        data-bs-target="#<?= $collapseId ?>"
        aria-expanded="false"
        aria-controls="<?= $collapseId ?>"
      >
        <!-- Header Order ID & Status -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
          <div class="d-flex align-items-center gap-2">
            <span class="fs-3"><?= htmlspecialchars($order['order_id']) ?></span>
            <small class="text-muted">(klik untuk cek proses)</small>
          </div>
          <div class="status-pill">
            Status: &nbsp;<?= htmlspecialchars($order['status']) ?>
          </div>
        </div>

        <!-- Daftar Produk dalam Order -->
        <div class="d-flex flex-column gap-3">
          <?php foreach ($order['items'] as $item): ?>
            <div class="d-flex align-items-start gap-3 gap-md-4">
              <div class="order-thumb">
                <div class="wire-img-box"></div>
              </div>

              <div>
                <div class="fs-3 lh-sm mb-1"><?= htmlspecialchars($item['nama']) ?></div>
                <table class="order-spec">
                  <tr>
                    <td>Kode</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($item['kode']) ?></td>
                  </tr>
                  <tr>
                    <td>Jumlah</td>
                    <td>:</td>
                    <td><?= (int) $item['jumlah'] ?></td>
                  </tr>
                  <tr>
                    <td>Harga</td>
                    <td>:</td>
                    <td>Rp. <?= number_format((int) $item['harga'], 0, ',', '.') ?></td>
                  </tr>
                </table>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- Total Harga -->
        <div class="d-flex justify-content-between align-items-center border-top mt-3 pt-2">
          <span class="fw-semibold fs-5">Total Harga</span>
          <span class="fw-bold fs-5">Rp. <?= number_format((int) $order['total_harga'], 0, ',', '.') ?></span>
        </div>

        <!-- Tahap Proses Order (Muncul saat card diklik) -->
        <div class="collapse" id="<?= $collapseId ?>">
          <div class="order-tracker-box">
            <div class="fw-bold fs-5 mb-3">Tahap Proses Order (<?= htmlspecialchars($order['order_id']) ?>):</div>

            <div class="d-flex flex-column gap-3">
              <?php foreach ($order['steps'] as $step): ?>
                <div class="d-flex align-items-center gap-3">
                  <?php if ($step['done']): ?>
                    <i class="bi bi-check-circle-fill check-verified" title="Selesai"></i>
                  <?php else: ?>
                    <i class="bi bi-circle check-pending" title="Menunggu"></i>
                  <?php endif; ?>

                  <div>
                    <div class="<?= $step['done'] ? 'fw-semibold text-dark' : 'text-muted' ?>">
                      <?= htmlspecialchars($step['label']) ?>
                    </div>
                    <div class="small text-muted"><?= htmlspecialchars($step['waktu']) ?></div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</main>

<?php include 'includes/foot.php'; ?>