let cart = [];

let buttons = document.querySelectorAll(".btn-outline-secondary");
let cartContainer = document.getElementById("cart-items");
let totalHarga = document.getElementById("cart-total");

buttons.forEach(function (btn) {
    btn.addEventListener("click", function () {
        let nama = this.parentElement.querySelector("h4").innerText;
        let hargaText = this.parentElement.querySelector(".text-muted").innerText;
        let harga = parseInt(hargaText.replace(/\D/g, ""));

        let sudahAda = cart.find(function (item) {
            return item.nama === nama;
        });

        if (sudahAda) {
            Swal.fire("Oops!", "Produk sudah ada di keranjang", "warning");
        } else {
            cart.push({ nama: nama, harga: harga });
            tampilkanKeranjang();
            Swal.fire("Berhasil!", nama + "Ditambahkan ke keranjang", "success");
        }
    });
});

function tampilkanKeranjang() {
    cartContainer.innerHTML = "";
    let total = 0;

    cart.forEach(function (item, index) {
        total += item.harga;

        let baris = document.createElement("div");
        baris.classList.add("cart-item");
        baris.innerHTML = `
            <span>${item.nama}</span>
            <span>Rp ${item.harga.toLocaleString()}</span>
            <button onclick="hapusItem(${index})">Batalkan</button>
        `;
        cartContainer.appendChild(baris);
    });

    totalHarga.innerText = "Rp " + total.toLocaleString();
}

function hapusItem(index) {
    let item = cart[index].nama;
    cart.splice(index, 1);
    tampilkanKeranjang();
    Swal.fire("Dihapus", item + "Telah dihapus dari keranjang", "info");
}

document.querySelectorAll(".filter-btn").forEach(button => {
  button.addEventListener("click", () => {
    const kategori = button.getAttribute("data-category");
    const items = document.querySelectorAll(".produk-item");

    items.forEach(item => {
      if (kategori === "all" || item.getAttribute("data-category") === kategori) {
        item.style.display = "block";
      } else {
        item.style.display = "none";
      }
    });
  });
});

