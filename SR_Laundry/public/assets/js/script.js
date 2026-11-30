document.addEventListener('DOMContentLoaded', () => {
    // Mobile sidebar toggle
    const sidebar = document.getElementById('appSidebar');
    const toggleBtn = document.getElementById('sidebarToggle');
    const backdrop = document.getElementById('sidebarBackdrop');

    if (toggleBtn && sidebar && backdrop) {
        const closeMenu = () => {
            sidebar.classList.remove('open');
            backdrop.classList.remove('open');
        };
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('open');
            backdrop.classList.toggle('open');
        });
        backdrop.addEventListener('click', closeMenu);
    }

    // Auto-hitung harga total pada form pesanan (mendukung select maupun checkbox multi-dropdown)
    const layananSelect = document.getElementById('id_layanan');
    const barangSelect = document.getElementById('id_barang');
    const layananChecks = document.querySelectorAll('input[name="id_layanan[]"]');
    const barangChecks = document.querySelectorAll('input[name="id_barang[]"]');
    const beratInput = document.getElementById('berat_cucian');
    const hargaTotalInput = document.getElementById('harga_total');
    const hargaPreview = document.getElementById('harga_total_preview');

    function recalculateTotal() {
        if (!beratInput || !hargaTotalInput) return;
        const berat = parseFloat(beratInput.value || '0');
        let total = 0;

        if (layananChecks.length > 0 && barangChecks.length > 0) {
            const checkedLayanan = Array.from(layananChecks).filter((c) => c.checked);
            const checkedBarang = Array.from(barangChecks).filter((c) => c.checked);
            checkedLayanan.forEach((l) => {
                checkedBarang.forEach((b) => {
                    const hl = parseFloat(l.dataset.harga || '0');
                    const hb = parseFloat(b.dataset.harga || '0');
                    total += (hl * berat) + hb;
                });
            });
        } else if (layananSelect && barangSelect) {
            const layananOpt = layananSelect.options[layananSelect.selectedIndex];
            const barangOpt = barangSelect.options[barangSelect.selectedIndex];
            const hargaLayanan = parseFloat(layananOpt?.dataset?.harga || '0');
            const hargaBarang = parseFloat(barangOpt?.dataset?.harga || '0');
            total = (hargaLayanan * berat) + hargaBarang;
        }

        total = Math.max(0, total);
        hargaTotalInput.value = total.toFixed(2);
        if (hargaPreview) {
            hargaPreview.textContent = 'Rp ' + Math.round(total).toLocaleString('id-ID');
        }
    }

    if (beratInput) {
        beratInput.addEventListener('input', recalculateTotal);
    }
    layananSelect?.addEventListener('change', recalculateTotal);
    barangSelect?.addEventListener('change', recalculateTotal);
    layananChecks.forEach((c) => c.addEventListener('change', recalculateTotal));
    barangChecks.forEach((c) => c.addEventListener('change', recalculateTotal));

    // Auto-isi data pelanggan saat memilih id_pengguna di form pesanan
    const penggunaSelect = document.getElementById('id_pengguna');
    const namaInput = document.getElementById('nama_pengguna');
    const hpInput = document.getElementById('no_hp_pengguna');
    const alamatInput = document.getElementById('alamat_pengguna');

    if (penggunaSelect && namaInput && hpInput && alamatInput) {
        penggunaSelect.addEventListener('change', () => {
            const opt = penggunaSelect.options[penggunaSelect.selectedIndex];
            if (opt && opt.value !== '') {
                namaInput.value = opt.dataset.nama || '';
                hpInput.value = opt.dataset.hp || '';
                alamatInput.value = opt.dataset.alamat || '';
            }
        });
    }

    // Auto-isi nominal saat memilih nota di form rekap pendapatan
    const notaSelect = document.getElementById('rekap_id_detail_pesanan');
    const nominalInput = document.getElementById('nominal_pendapatan');
    if (notaSelect && nominalInput) {
        notaSelect.addEventListener('change', () => {
            const opt = notaSelect.options[notaSelect.selectedIndex];
            if (opt && opt.dataset.total) {
                nominalInput.value = opt.dataset.total;
            }
        });
    }

    // Multi-select checkbox dropdown
    const dropdowns = document.querySelectorAll('.multi-dropdown');
    dropdowns.forEach((dd) => {
        const toggle = dd.querySelector('.multi-dropdown-toggle');
        const label = dd.querySelector('.multi-dropdown-text');
        const placeholder = dd.dataset.placeholder || 'Pilih opsi';
        const checkboxes = dd.querySelectorAll('input[type="checkbox"]');

        const updateLabel = () => {
            const checked = Array.from(checkboxes).filter((cb) => cb.checked);
            if (checked.length === 0) {
                label.textContent = placeholder;
                label.style.color = 'var(--text-muted)';
            } else {
                label.textContent = checked.map((cb) => cb.dataset.label).join(', ');
                label.style.color = 'var(--text-main)';
            }
        };

        toggle?.addEventListener('click', (e) => {
            e.stopPropagation();
            dropdowns.forEach((other) => {
                if (other !== dd) other.classList.remove('open');
            });
            dd.classList.toggle('open');
        });

        checkboxes.forEach((cb) => cb.addEventListener('change', updateLabel));
        updateLabel();
    });

    document.addEventListener('click', (e) => {
        dropdowns.forEach((dd) => {
            if (!dd.contains(e.target)) {
                dd.classList.remove('open');
            }
        });
    });
});
