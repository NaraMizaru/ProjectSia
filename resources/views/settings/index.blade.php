@extends('layout.app')

@section('content')
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-sliders me-2 text-primary"></i>Tampilan & Identitas Aplikasi
                    </h5>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('settings.update') }}" method="POST" id="settingsForm">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="app_name" class="form-label fw-semibold">Nama Aplikasi</label>
                            <input type="text" class="form-control" id="app_name" name="app_name" maxlength="50"
                                value="{{ old('app_name', $setting->app_name) }}" required>
                            <div class="form-text">Ditampilkan di sidebar, judul halaman browser, dan halaman login.</div>
                        </div>

                        <div class="mb-4">
                            <label for="sidebar_color" class="form-label fw-semibold">Warna Sidebar</label>
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <input type="color" class="form-control form-control-color" id="sidebar_color"
                                    name="sidebar_color" value="{{ old('sidebar_color', $setting->sidebar_color) }}"
                                    title="Pilih warna sidebar">
                                <code id="sidebarColorHex"
                                    class="px-2 py-1 bg-light rounded border">{{ old('sidebar_color', $setting->sidebar_color) }}</code>
                            </div>
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                @foreach ($presets as $hex => $label)
                                    <button type="button"
                                        class="btn btn-sm border d-flex align-items-center gap-1 preset-color-btn"
                                        data-color="{{ $hex }}" title="{{ $label }}">
                                        <span class="rounded-circle d-inline-block border"
                                            style="width: 14px; height: 14px; background-color: {{ $hex }};"></span>
                                        <span class="small">{{ $label }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="font_accent" class="form-label fw-semibold">Font Accent</label>
                            <select class="form-select" id="font_accent" name="font_accent">
                                @foreach ($fonts as $key => $font)
                                    <option value="{{ $key }}" data-css="{{ $font['css'] }}"
                                        data-google="{{ $font['google'] ?? '' }}"
                                        {{ old('font_accent', $setting->font_accent) === $key ? 'selected' : '' }}>
                                        {{ $font['label'] }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">Diterapkan pada judul halaman, branding sidebar, dan heading kartu.</div>
                        </div>

                        <div class="d-flex justify-content-between pt-2">
                            <button type="button" class="btn btn-outline-secondary" id="resetDefaultBtn">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Default
                            </button>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-check-lg me-1"></i> Simpan Pengaturan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-eye me-2 text-primary"></i>Preview Langsung
                    </h5>
                </div>
                <div class="card-body">
                    <div class="border rounded overflow-hidden d-flex" style="min-height: 260px;">
                        <div id="previewSidebar" class="p-3 d-flex flex-column"
                            style="width: 42%; background-color: {{ old('sidebar_color', $setting->sidebar_color) }};">
                            <h5 id="previewAppName" class="mb-3 fw-bold text-truncate">
                                <i class="bi bi-wallet2 me-1"></i><span>{{ old('app_name', $setting->app_name) }}</span>
                            </h5>
                            <div class="small mb-2 px-2 py-1 rounded bg-primary text-white">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard
                            </div>
                            <div class="small mb-2 px-2 py-1 preview-muted">
                                <i class="bi bi-arrow-down-circle me-1"></i> Kas Masuk
                            </div>
                            <div class="small px-2 py-1 preview-muted">
                                <i class="bi bi-gear me-1"></i> Pengaturan
                            </div>
                        </div>
                        <div class="p-3 bg-light flex-grow-1">
                            <h5 id="previewHeading" class="border-bottom pb-2 mb-3">Dashboard</h5>
                            <div class="card border-0 shadow-sm">
                                <div class="card-body p-2">
                                    <div class="small text-muted">Total Saldo Kas</div>
                                    <div id="previewCardValue" class="fw-bold fs-6">Rp 12.500.000</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const appNameInput = document.getElementById('app_name');
            const colorInput = document.getElementById('sidebar_color');
            const colorHex = document.getElementById('sidebarColorHex');
            const fontSelect = document.getElementById('font_accent');
            const resetBtn = document.getElementById('resetDefaultBtn');

            const previewSidebar = document.getElementById('previewSidebar');
            const previewAppName = document.getElementById('previewAppName');
            const previewHeading = document.getElementById('previewHeading');
            const previewCardValue = document.getElementById('previewCardValue');

            function isLightHex(hex) {
                const clean = hex.replace('#', '');
                if (clean.length !== 6) return false;
                const r = parseInt(clean.substring(0, 2), 16);
                const g = parseInt(clean.substring(2, 4), 16);
                const b = parseInt(clean.substring(4, 6), 16);
                return (0.299 * r + 0.587 * g + 0.114 * b) / 255 > 0.6;
            }

            function loadGoogleFont(googleQuery) {
                if (!googleQuery) return;
                const id = 'preview-gfont-' + googleQuery.split(':')[0];
                if (document.getElementById(id)) return;
                const link = document.createElement('link');
                link.id = id;
                link.rel = 'stylesheet';
                link.href = 'https://fonts.googleapis.com/css2?family=' + googleQuery + '&display=swap';
                document.head.appendChild(link);
            }

            function updatePreview() {
                const name = appNameInput.value.trim() || 'KasApp';
                const color = colorInput.value;
                const selectedOption = fontSelect.options[fontSelect.selectedIndex];
                const fontCss = selectedOption.dataset.css;
                const googleQuery = selectedOption.dataset.google;

                loadGoogleFont(googleQuery);

                previewAppName.querySelector('span').textContent = name;
                colorHex.textContent = color;
                previewSidebar.style.backgroundColor = color;

                const light = isLightHex(color);
                previewSidebar.style.color = light ? '#212529' : '#ffffff';
                previewSidebar.querySelectorAll('.preview-muted').forEach(function(el) {
                    el.style.color = light ? 'rgba(33, 37, 41, 0.7)' : 'rgba(255, 255, 255, 0.65)';
                });

                previewAppName.style.fontFamily = fontCss;
                previewHeading.style.fontFamily = fontCss;
                previewCardValue.style.fontFamily = fontCss;
            }

            appNameInput.addEventListener('input', updatePreview);
            colorInput.addEventListener('input', updatePreview);
            fontSelect.addEventListener('change', updatePreview);

            document.querySelectorAll('.preset-color-btn').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    colorInput.value = this.dataset.color;
                    updatePreview();
                });
            });

            resetBtn.addEventListener('click', function() {
                appNameInput.value = 'KasApp';
                colorInput.value = '#212529';
                fontSelect.value = 'System Default';
                updatePreview();
            });

            updatePreview();
        });
    </script>
@endsection
