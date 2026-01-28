@extends('layouts.app')

@section('title', 'Kasir')

@push('styles')
<style>
    .cart-item {
        border-bottom: 1px solid #dee2e6;
        padding: 10px 0;
    }
    .cart-item:last-child {
        border-bottom: none;
    }
    .barcode-input {
        font-size: 1.5rem;
        text-align: center;
        letter-spacing: 2px;
    }
    .cart-container {
        max-height: 500px;
        overflow-y: auto;
    }
    .total-section {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
    }
</style>
@endpush

@section('content')
<!-- Inner Banner -->
<div class="inner-banner inner-bg7">
    <div class="container">
        <div class="inner-title text-center">
            <h3>Kasir</h3>
            <ul>
                <li>
                    <a href="{{ route('dashboard') }}">Home</a>
                </li>
                <li>
                    <i class='bx bxs-chevrons-right'></i>
                </li>
                <li>Kasir</li>
            </ul>
        </div>
    </div>
</div>
<!-- Inner Banner End -->

<!-- Start Kasir Area -->
<section class="ptb-100">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="contact-wrap-form mb-4">
                    <div class="section-title">
                        <h3><i class='bx bx-scan'></i> Scan Barcode</h3>
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control barcode-input" id="barcode" 
                               placeholder="Scan atau ketik barcode" autofocus>
                        <small class="text-muted">Tekan Enter setelah scan/input barcode</small>
                    </div>
                    <div id="product-info" class="alert alert-info d-none"></div>
                </div>

                <div class="contact-wrap-form">
                    <div class="section-title">
                        <h3><i class='bx bx-cart'></i> Keranjang</h3>
                    </div>
                    <div id="cart-container" class="cart-container">
                        <p class="text-muted text-center py-4">Keranjang kosong. Mulai scan barang.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contact-wrap-form total-section" style="position: sticky; top: 20px;">
                    <div class="section-title">
                        <h3><i class='bx bx-calculator'></i> Total</h3>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subtotal</label>
                        <h3 id="subtotal" class="text-primary">Rp 0</h3>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Total</label>
                        <h2 id="total" class="text-success">Rp 0</h2>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <div class="form-group">
                            <label for="bayar">Bayar</label>
                            <input type="number" class="form-control" id="bayar" 
                                   placeholder="0" min="0" step="1000">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kembalian</label>
                        <h4 id="kembalian" class="text-info">Rp 0</h4>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <div class="form-group">
                            <label for="payment_method">Metode Pembayaran <span class="text-danger">*</span></label>
                            <select class="form-control" id="payment_method" required>
                                <option value="">Pilih Metode</option>
                                <option value="tunai">Tunai</option>
                                <option value="gopay">GoPay</option>
                                <option value="ovo">OVO</option>
                                <option value="dana">DANA</option>
                                <option value="shopeepay">ShopeePay</option>
                                <option value="linkaja">LinkAja</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="bank_bca">Bank BCA</option>
                                <option value="bank_mandiri">Bank Mandiri</option>
                                <option value="bank_bni">Bank BNI</option>
                                <option value="bank_bri">Bank BRI</option>
                            </select>
                        </div>
                    </div>
                    <button type="button" class="default-btn btn-two w-100 mb-2" id="btn-bayar" disabled>
                        <i class='bx bx-check-circle'></i> Bayar
                    </button>
                    <button type="button" class="default-btn w-100" id="btn-reset">
                        <i class='bx bx-reset'></i> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Kasir Area -->

<!-- Modal Cancel Item (Kasir & Leader Kasir) -->
<div class="modal fade" id="cancelItemModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Batalkan Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Masukkan <strong>PIN Leader Kasir</strong> untuk membatalkan item:</p>
                <input type="password" class="form-control" id="cancel-pin" 
                       placeholder="Masukkan PIN" maxlength="6">
                <div id="cancel-error" class="text-danger mt-2 d-none"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="default-btn" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="default-btn btn-two" style="background: #dc3545;" id="btn-confirm-cancel">Konfirmasi</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let cart = [];
let cancelItemIndex = null;
const userRole = '{{ auth()->user()->role }}';

// Barcode input handler
$('#barcode').on('keypress', function(e) {
    if (e.which === 13) {
        e.preventDefault();
        const barcode = $(this).val().trim();
        if (barcode) {
            scanProduct(barcode);
            $(this).val('');
        }
    }
});

function scanProduct(barcode) {
    $.ajax({
        url: '{{ route("transaction.scan") }}',
        method: 'POST',
        data: {
            barcode: barcode,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.success) {
                addToCart(response.product);
                $('#product-info').removeClass('d-none alert-danger')
                    .addClass('alert-success')
                    .text('Barang ditemukan: ' + response.product.nama);
                setTimeout(() => {
                    $('#product-info').addClass('d-none');
                }, 2000);
            }
        },
        error: function(xhr) {
            const message = xhr.responseJSON?.message || 'Barang tidak ditemukan';
            $('#product-info').removeClass('d-none alert-success')
                .addClass('alert-danger')
                .text(message);
            setTimeout(() => {
                $('#product-info').addClass('d-none');
            }, 3000);
        }
    });
}

function addToCart(product) {
    const existingIndex = cart.findIndex(item => item.product_id === product.id);
    
    if (existingIndex >= 0) {
        cart[existingIndex].qty += 1;
        cart[existingIndex].subtotal = cart[existingIndex].qty * cart[existingIndex].harga_jual;
    } else {
        cart.push({
            product_id: product.id,
            kode_barang: product.kode_barang,
            nama: product.nama,
            harga_jual: parseFloat(product.harga_jual),
            harga_beli: parseFloat(product.harga_beli),
            qty: 1,
            subtotal: parseFloat(product.harga_jual)
        });
    }
    
    updateCartDisplay();
    updateTotal();
}

function removeFromCart(index) {
    // Baik kasir maupun leader_kasir harus memasukkan PIN untuk membatalkan item
    cancelItemIndex = index;
    $('#cancelItemModal').modal('show');
    $('#cancel-pin').val('');
    $('#cancel-error').addClass('d-none');
}

$('#btn-confirm-cancel').on('click', function() {
    const pin = $('#cancel-pin').val();
    
    $.ajax({
        url: '{{ route("transaction.cancel-item") }}',
        method: 'POST',
        data: {
            pin: pin,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.success) {
                cart.splice(cancelItemIndex, 1);
                updateCartDisplay();
                updateTotal();
                $('#cancelItemModal').modal('hide');
            }
        },
        error: function(xhr) {
            const message = xhr.responseJSON?.message || 'PIN salah';
            $('#cancel-error').removeClass('d-none').text(message);
        }
    });
});

function updateQty(index, newQty) {
    if (newQty <= 0) {
        removeFromCart(index);
        return;
    }
    cart[index].qty = parseInt(newQty);
    cart[index].subtotal = cart[index].qty * cart[index].harga_jual;
    updateCartDisplay();
    updateTotal();
}

function updateCartDisplay() {
    const container = $('#cart-container');
    
    if (cart.length === 0) {
        container.html('<p class="text-muted text-center py-4">Keranjang kosong. Mulai scan barang.</p>');
        return;
    }
    
    let html = '';
    cart.forEach((item, index) => {
        html += `
            <div class="cart-item">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <h6 class="mb-1">${item.nama}</h6>
                        <small class="text-muted">${item.kode_barang}</small>
                        <div class="mt-2">
                            <div class="input-group input-group-sm" style="width: 150px;">
                                <button class="default-btn btn-sm" type="button" 
                                        onclick="updateQty(${index}, ${item.qty - 1})">-</button>
                                <input type="number" class="form-control text-center" 
                                       value="${item.qty}" min="1"
                                       onchange="updateQty(${index}, this.value)">
                                <button class="default-btn btn-sm" type="button" 
                                        onclick="updateQty(${index}, ${item.qty + 1})">+</button>
                            </div>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold">Rp ${formatNumber(item.subtotal)}</div>
                        <small class="text-muted">Rp ${formatNumber(item.harga_jual)} x ${item.qty}</small>
                        <div class="mt-2">
                                <button class="default-btn btn-sm" style="background: #dc3545;" onclick="removeFromCart(${index})">
                                <i class='bx bx-trash'></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    
    container.html(html);
}

function updateTotal() {
    const subtotal = cart.reduce((sum, item) => sum + item.subtotal, 0);
    const total = subtotal;
    
    $('#subtotal').text('Rp ' + formatNumber(subtotal));
    $('#total').text('Rp ' + formatNumber(total));
    
    // Update kembalian
    const bayar = parseFloat($('#bayar').val()) || 0;
    const kembalian = bayar - total;
    $('#kembalian').text('Rp ' + formatNumber(Math.max(0, kembalian)));
    
    // Enable/disable bayar button
    const paymentMethod = $('#payment_method').val();
    $('#btn-bayar').prop('disabled', cart.length === 0 || kembalian < 0 || !paymentMethod);
}

$('#payment_method').on('change', function() {
    updateTotal();
});

$('#bayar').on('input', function() {
    updateTotal();
});

$('#btn-bayar').on('click', function() {
    if (cart.length === 0) {
        alert('Keranjang kosong!');
        return;
    }
    
    const bayar = parseFloat($('#bayar').val()) || 0;
    const total = cart.reduce((sum, item) => sum + item.subtotal, 0);
    
    if (bayar < total) {
        alert('Jumlah bayar kurang!');
        return;
    }
    
    const paymentMethod = $('#payment_method').val();
    if (!paymentMethod) {
        alert('Pilih metode pembayaran terlebih dahulu!');
        return;
    }
    
    // Prepare transaction data
    const transactionData = {
        items: cart.map(item => ({
            product_id: item.product_id,
            qty: item.qty,
            harga_jual: item.harga_jual,
            harga_beli: item.harga_beli,
            subtotal: item.subtotal
        })),
        payment_method: paymentMethod,
        total: total,
        bayar: bayar,
        kembalian: bayar - total,
        _token: '{{ csrf_token() }}'
    };
    
    $.ajax({
        url: '{{ route("transaction.store") }}',
        method: 'POST',
        data: transactionData,
        success: function(response) {
            if (response.success) {
                // Open print window
                // Cetak langsung menggunakan template nota thermal 80mm
                const printUrl = '{{ url("transaction") }}/' + response.transaction.id + '/print-80mm';
                window.open(printUrl, '_blank');
                
                // Reset cart
                cart = [];
                updateCartDisplay();
                updateTotal();
                $('#bayar').val('');
                $('#barcode').focus();
                
                alert('Transaksi berhasil!');
            }
        },
        error: function(xhr) {
            const message = xhr.responseJSON?.message || 'Gagal menyimpan transaksi';
            alert(message);
        }
    });
});

$('#btn-reset').on('click', function() {
    if (confirm('Yakin ingin reset keranjang?')) {
        cart = [];
        updateCartDisplay();
        updateTotal();
        $('#bayar').val('');
        $('#payment_method').val('');
        $('#barcode').focus();
    }
});

function formatNumber(num) {
    return new Intl.NumberFormat('id-ID').format(num);
}

// Focus barcode input on page load
$('#barcode').focus();
</script>
@endpush
@endsection
