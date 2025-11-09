let keranjang = [];

function tambahKeranjang(nama, harga) {
  const item = keranjang.find((i) => i.nama === nama);

  if (item) {
    alert("Barang ini sudah ada di keranjang!");
  } else {
    keranjang.push({ nama, harga, jumlah: 1 });
  }

  tampilkanKeranjang();
}

function tambahJumlah(index) {
  keranjang[index].jumlah++;
  tampilkanKeranjang();
}

function hapusItem(index) {
  keranjang.splice(index, 1);
  tampilkanKeranjang();
}

function tampilkanKeranjang() {
  const list = document.getElementById("daftar-keranjang");
  const totalEl = document.getElementById("total");
  list.innerHTML = "";

  let total = 0;

  keranjang.forEach((item, i) => {
    const subtotal = item.harga * item.jumlah;
    total += subtotal;

    list.innerHTML += `
      <li>
        ${item.nama} - Rp ${item.harga.toLocaleString()} x ${item.jumlah}
        <div>
          <button onclick="tambahJumlah(${i})">+</button>
          <button onclick="hapusItem(${i})">Hapus</button>
        </div>
      </li>
    `;
  });

  totalEl.textContent = `Total: Rp ${total.toLocaleString()}`;
}
