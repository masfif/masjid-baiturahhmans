<h2>Terima kasih atas donasi Anda 🙏</h2>

<p>Nama: {{ $donasi->nama }}</p>
<p>Program: {{ $donasi->program->judul }}</p>
<p>Nominal: Rp {{ number_format($donasi->nominal, 0, ',', '.') }}</p>
<p>Tanggal: {{ $donasi->tanggal_transaksi }}</p>

<p>Semoga menjadi amal jariyah 🤲</p>
