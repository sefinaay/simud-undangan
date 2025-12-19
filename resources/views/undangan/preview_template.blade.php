<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.6;
            color: #000;
            margin: 0;
            padding: 0;
            background: white;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 40px;
            background: white;
        }
        
        /* Kop Surat */
        .kop-surat {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #0A2342;
            padding-bottom: 20px;
        }
        .logo {
            width: 90px;
            height: 90px;
            margin-right: 25px;
        }
        .instansi-info {
            text-align: left;
            flex: 1;
        }
        .instansi-info h1 {
            font-size: 14pt;
            font-weight: bold;
            margin: 0 0 3px 0;
            color: #0A2342;
            letter-spacing: 0.5px;
        }
        .instansi-info h2 {
            font-size: 13pt;
            font-weight: bold;
            margin: 0 0 3px 0;
            color: #1E5A8C;
        }
        .instansi-info p {
            font-size: 10pt;
            margin: 2px 0;
            color: #333;
        }
        
        /* Nomor dan Hal */
        .surat-info {
            text-align: right;
            margin-bottom: 40px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #0A2342;
        }
        .nomor-hal {
            font-size: 11pt;
            line-height: 1.8;
        }
        .nomor-hal strong {
            color: #0A2342;
        }
        
        /* Kepada Yth */
        .kepada-section {
            margin-bottom: 20px;
        }
        .kepada-section h3 {
            font-size: 12pt;
            font-weight: bold;
            margin-bottom: 15px;
            color: #0A2342;
        }
        .dosen-list {
            margin-left: 30px;
            line-height: 1.8;
        }
        .dosen-item {
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px dashed #ddd;
        }
        .dosen-item:last-child {
            border-bottom: none;
        }
        .dosen-nama {
            font-weight: bold;
            color: #0A2342;
        }
        .dosen-detail {
            font-size: 11pt;
            color: #555;
        }
        
        /* Alamat */
        .alamat-section {
            margin: 25px 0;
            padding-left: 30px;
        }
        
        /* Salam Pembuka */
        .salam-pembuka {
            text-align: center;
            margin: 25px 0;
            font-weight: bold;
            color: #0A2342;
        }
        .pembukaan {
            text-align: center;
            font-style: italic;
            margin-bottom: 30px;
            color: #555;
        }
        
        /* Isi Surat */
        .content {
            text-align: justify;
            line-height: 1.8;
        }
        .content p {
            margin: 15px 0;
            text-indent: 40px;
        }
        
        /* Detail Kegiatan */
        .detail-kegiatan {
            margin: 25px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #ddd;
        }
        .detail-item {
            margin: 8px 0;
        }
        .detail-label {
            display: inline-block;
            width: 150px;
            font-weight: bold;
            color: #0A2342;
        }
        .detail-value {
            display: inline-block;
        }
        
        /* Detail Kegiatan Text */
        .detail-text {
            margin: 15px 0;
            padding: 15px;
            background: white;
            border-left: 3px solid #1E5A8C;
            border-radius: 4px;
        }
        
        /* Penutup */
        .penutup {
            margin: 30px 0 40px 0;
            text-align: justify;
        }
        
        /* Tanda Tangan */
        .ttd-section {
            margin-top: 80px;
            text-align: center;
            position: relative;
        }
        .ttd-box {
            display: inline-block;
            text-align: center;
            min-width: 300px;
        }
        .ttd-judul {
            font-weight: bold;
            margin-bottom: 60px;
            color: #0A2342;
        }
        .ttd-space {
            height: 60px;
            margin: 10px 0;
            border-bottom: 1px solid #000;
            width: 200px;
            margin: 0 auto 10px auto;
        }
        .ttd-name {
            font-weight: bold;
            margin-top: 10px;
            color: #0A2342;
        }
        .ttd-nim {
            font-size: 11pt;
            margin-top: 5px;
        }
        
        /* Utility */
        .text-center {
            text-align: center;
        }
        .mb-10 {
            margin-bottom: 10px;
        }
        .mb-20 {
            margin-bottom: 20px;
        }
        .mt-30 {
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Kop Surat -->
        <div class="kop-surat">
            <div class="logo">
                <img src="{{ asset('images/logo-ub.jpg') }}" alt="FILKOM UB"
                     alt="FILKOM UB" style="width: 90px; height: 90px; object-fit: contain;">
            </div>
            <div class="instansi-info">
                <h1>UNIVERSITAS BRAWIJAYA</h1>
                <h2>FAKULTAS ILMU KOMPUTER</h2>
                <p>Gedung A, Jl. Veteran No.8, Ketawanggede, Kec. Lowokwaru, Kota Malang, Jawa Timur 65145</p>
                <p>Telp: (0341) 577911 | Email: filkom@ub.ac.id | Website: filkom.ub.ac.id</p>
            </div>
        </div>
        
        <!-- Nomor dan Hal -->
        <div class="surat-info">
            <div class="nomor-hal">
                <p><strong>Nomor</strong>: {{ $nomor_surat }}</p>
                <p><strong>Hal</strong>: Undangan {{ ucfirst($data['jenis_kegiatan']) }}</p>
            </div>
        </div>
        
        <!-- Kepada Yth -->
        <div class="kepada-section">
            <h3>Kepada Yth.</h3>
            <div class="dosen-list">
                @foreach($dosens as $dosen)
                <div class="dosen-item">
                    <div class="dosen-nama">
                        @if($dosen->gelar_depan){{ $dosen->gelar_depan }} @endif
                        {{ $dosen->nama }}@if($dosen->gelar_belakang), {{ $dosen->gelar_belakang }}@endif
                    </div>
                    <div class="dosen-detail">
                        NIP: {{ $dosen->nip ?? '-' }} | 
                        {{ $dosen->fakultas ?? 'Fakultas Ilmu Komputer' }}
                        @if($dosen->prodi) - {{ $dosen->prodi }}@endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        
        <!-- Alamat -->
        <div class="alamat-section">
            <p>Fakultas Ilmu Komputer</p>
            <p>Universitas Brawijaya</p>
            <p>di Malang</p>
        </div>
        
        <!-- Salam Pembuka -->
        <div class="salam-pembuka">
            Assalamu'alaikum Wr. Wb.
        </div>
        
        <div class="pembukaan">
            Salam sejahtera untuk kita semua. Semoga kita senantiasa berada dalam lindungan Allah SWT, Tuhan Yang Maha Esa.
        </div>
        
        <!-- Isi Surat -->
        <div class="content">
            <p>
                Sehubungan dengan akan diselenggarakannya <strong>{{ $data['judul_acara'] }}</strong>, 
                yang akan dilaksanakan pada:
            </p>
            
            <!-- Detail Kegiatan -->
            <div class="detail-kegiatan">
                <div class="detail-item">
                    <span class="detail-label">Hari, tanggal</span>
                    <span class="detail-value">: {{ $tanggal_formatted }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Waktu</span>
                    <span class="detail-value">: {{ $waktu_formatted }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Tempat</span>
                    <span class="detail-value">: {{ $data['tempat'] }}</span>
                </div>
            </div>
            
            @if(!empty($data['deskripsi_acara']))
            <div class="detail-text">
                {{ $data['deskripsi_acara'] }} pada kegiatan {{ ucfirst($data['jenis_kegiatan']) }} tersebut.
            </div>
            @endif
            
            <!-- Penutup -->
            <div class="penutup">
                <p>
                    Demikian surat undangan ini kami sampaikan. Atas perhatian dan kesediaan Bapak/Ibu, 
                    kami ucapkan terima kasih.
                </p>
            </div>
        </div>
        
        <!-- Salam Penutup -->
        <div class="salam-pembuka mt-30">
            Wassalamu'alaikum Wr. Wb.
        </div>
        
        <!-- Tanda Tangan -->
        <div class="ttd-section">
            <div class="ttd-box">
                <div class="ttd-judul">
                    Ketua Pelaksana {{ ucfirst($data['jenis_kegiatan']) }}
                </div>
                
                <div class="ttd-space"></div>
                
                <div class="ttd-name">{{ $data['nama_penanggungjawab'] }}</div>
                <div class="ttd-nim">NIM. {{ $data['nim_penanggungjawab'] }}</div>
            </div>
        </div>
        
        <!-- Tanggal -->
        <div class="text-center mt-30">
            <p>Malang, {{ $current_date }}</p>
        </div>
    </div>
</body>
</html>