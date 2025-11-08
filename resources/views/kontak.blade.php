<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Aktivitas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Kontak</title>
</head>
<body>
    @include('navigasi')

    <h1>Kontak</h1>
    <p>email : <a href="mailto:adiu02722@gmail.com">adiu02722@gmail.com</a></p>
    <p>Instagram : <a href="https://instagram.com/adiu02722" target="_blank">adiu02722</a></p>
            <h2 class="mb-4 text-center">Hubungi Saya</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Oops!</strong> Ada kesalahan:<br>
                <ul>
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('kontak.kirim') }}" method="POST" id="formKontak">
            @csrf

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>

            <div id="pesanContainer">
                <div class="mb-3 pesan-group">
                    <label>Pesan</label>
                    <textarea name="pesan" class="form-control" required>{{ old('pesan') }}</textarea>
                </div>
            </div>

            <button type="button" id="tambahPesan" class="btn btn-secondary mb-3">+ Tambah Pesan</button>
            <button type="submit" class="btn btn-success w-100">Kirim ke WhatsApp</button>
        </form>
    </div>
</div>

<script>
    const tambahPesan = document.getElementById('tambahPesan');
    const pesanContainer = document.getElementById('pesanContainer');

    tambahPesan.addEventListener('click', () => {
        const newPesan = document.createElement('div');
        newPesan.classList.add('mb-3', 'pesan-group');
        newPesan.innerHTML = `
            <label>Pesan Tambahan</label>
            <textarea name="pesan" class="form-control" required></textarea>
        `;
        pesanContainer.appendChild(newPesan);
    });
</script>
</body>
</html>
