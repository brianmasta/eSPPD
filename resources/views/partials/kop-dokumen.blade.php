<div class="kop">
    <div class="logo">@if($logoDataUri)<img src="{{ $logoDataUri }}" alt="Logo">@else LOGO @endif</div>
    <div class="prov">{{ $settings['nama_pemerintah'] }}</div>
    <div class="instansi">{{ $settings['nama_instansi'] }}</div>
    <div class="alamat">{{ $settings['alamat_instansi'] }}</div>
</div>
