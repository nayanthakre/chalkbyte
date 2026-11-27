@extends('admin.layouts.app')

@section('title', 'Manage Vision & Mission')
@section('page_title', 'Vision & Mission Management')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Our Vision & Mission</h4>
            <p class="text-muted small mb-0">Define the overarching purpose, guiding philosophy, and daily commitments of Chalkbyte.</p>
        </div>
        <a href="{{ route('home') }}#vision-mission" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3">
            <i class="bi bi-box-arrow-up-right me-1"></i> Preview Section
        </a>
    </div>

    <form action="{{ route('admin.vision-mission.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Section Headers Card -->
        <div class="admin-card mb-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-compass text-primary me-2"></i> Section Header
                </h5>
                <div class="form-check form-switch mb-0">
                    <input class="form-check-input" type="checkbox" name="is_active" id="vm_active" value="1" {{ old('is_active', $visionMission->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold small" for="vm_active">
                        Show on Homepage
                    </label>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-5">
                    <label for="badge_title" class="form-label">Badge / Subtitle</label>
                    <input type="text" name="badge_title" id="badge_title" class="form-control" value="{{ old('badge_title', $visionMission->badge_title) }}" placeholder="OUR CORE PILLARS">
                </div>
                <div class="col-md-7">
                    <label for="heading" class="form-label">Section Heading <span class="text-danger">*</span></label>
                    <input type="text" name="heading" id="heading" class="form-control @error('heading') is-invalid @enderror" value="{{ old('heading', $visionMission->heading) }}" required>
                    @error('heading') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label for="subheading" class="form-label">Section Subheading / Philosophy</label>
                    <textarea name="subheading" id="subheading" rows="2" class="form-control" placeholder="Our foundational philosophy centers on bridging skill gaps and enabling transformative career opportunities for all.">{{ old('subheading', $visionMission->subheading) }}</textarea>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left: Our Vision -->
            <div class="col-lg-6">
                <div class="admin-card h-100">
                    <div class="d-flex align-items-center gap-2 mb-3 border-bottom pb-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg-primary text-white" style="width: 36px; height: 36px;">
                            <i class="bi bi-eye-fill"></i>
                        </div>
                        <h5 class="fw-bold mb-0 text-primary">Vision Block</h5>
                    </div>

                    <!-- Vision Title & Subtitle -->
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label for="vision_title" class="form-label">Vision Title <span class="text-danger">*</span></label>
                            <input type="text" name="vision_title" id="vision_title" class="form-control @error('vision_title') is-invalid @enderror" value="{{ old('vision_title', $visionMission->vision_title) }}" required>
                            @error('vision_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="vision_subtitle" class="form-label">Vision Subtitle</label>
                            <input type="text" name="vision_subtitle" id="vision_subtitle" class="form-control" value="{{ old('vision_subtitle', $visionMission->vision_subtitle) }}" placeholder="Where we are guiding the future">
                        </div>
                    </div>

                    <!-- Vision Description -->
                    <div class="mb-3">
                        <label for="vision_description" class="form-label">Vision Description <span class="text-danger">*</span></label>
                        <textarea name="vision_description" id="vision_description" rows="5" class="form-control @error('vision_description') is-invalid @enderror" required>{{ old('vision_description', $visionMission->vision_description) }}</textarea>
                        @error('vision_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- Vision Key Points -->
                    @php
                        $vPointsText = '';
                        if (!empty($visionMission->vision_points)) {
                            if (is_array($visionMission->vision_points)) {
                                $vPointsText = implode("\n", $visionMission->vision_points);
                            } else {
                                $decoded = json_decode($visionMission->vision_points, true);
                                $vPointsText = is_array($decoded) ? implode("\n", $decoded) : $visionMission->vision_points;
                            }
                        }
                    @endphp
                    <div class="mb-3">
                        <label for="vision_points" class="form-label">Vision Key Points (Enter one per line)</label>
                        <textarea name="vision_points" id="vision_points" rows="4" class="form-control" placeholder="Global accessibility without friction&#10;Lifelong upskilling pathways&#10;Inclusive learning cohorts">{{ old('vision_points', $vPointsText) }}</textarea>
                    </div>

                    <!-- Vision Image -->
                    <div class="mb-3">
                        <label for="vision_image" class="form-label">Vision Graphic / Icon (Optional)</label>
                        <input type="file" name="vision_image" id="vision_image" class="form-control" accept="image/*" onchange="previewFile(this, 'visionPreview')">
                        @php
                            $vImg = (!empty($visionMission->vision_image) && file_exists(public_path($visionMission->vision_image))) ? asset($visionMission->vision_image) : asset('images/vm_eye_icon_perfect.png');
                        @endphp
                        <div class="mt-2 text-center p-2 bg-light rounded border">
                            <img id="visionPreview" src="{{ $vImg }}?v={{ time() }}" alt="Vision Image" class="img-fluid rounded" style="max-height: 100px; object-fit: contain;">
                        </div>
                        @if(!empty($visionMission->vision_image) && str_starts_with($visionMission->vision_image, 'uploads/'))
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="remove_vision_image" id="remove_vision_image" value="1">
                                <label class="form-check-label text-danger small fw-semibold" for="remove_vision_image">
                                    Reset to default Vision eye icon
                                </label>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right: Our Mission -->
            <div class="col-lg-6">
                <div class="admin-card h-100">
                    <div class="d-flex align-items-center gap-2 mb-3 border-bottom pb-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg-info text-white" style="width: 36px; height: 36px; background-color: #2475D5 !important;">
                            <i class="bi bi-bullseye"></i>
                        </div>
                        <h5 class="fw-bold mb-0 text-secondary-blue">Mission Block</h5>
                    </div>

                    <!-- Mission Title & Subtitle -->
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label for="mission_title" class="form-label">Mission Title <span class="text-danger">*</span></label>
                            <input type="text" name="mission_title" id="mission_title" class="form-control @error('mission_title') is-invalid @enderror" value="{{ old('mission_title', $visionMission->mission_title) }}" required>
                            @error('mission_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="mission_subtitle" class="form-label">Mission Subtitle</label>
                            <input type="text" name="mission_subtitle" id="mission_subtitle" class="form-control" value="{{ old('mission_subtitle', $visionMission->mission_subtitle) }}" placeholder="How we deliver value every day">
                        </div>
                    </div>

                    <!-- Mission Description -->
                    <div class="mb-3">
                        <label for="mission_description" class="form-label">Mission Description <span class="text-danger">*</span></label>
                        <textarea name="mission_description" id="mission_description" rows="5" class="form-control @error('mission_description') is-invalid @enderror" required>{{ old('mission_description', $visionMission->mission_description) }}</textarea>
                        @error('mission_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- Mission Key Points -->
                    @php
                        $mPointsText = '';
                        if (!empty($visionMission->mission_points)) {
                            if (is_array($visionMission->mission_points)) {
                                $mPointsText = implode("\n", $visionMission->mission_points);
                            } else {
                                $decoded = json_decode($visionMission->mission_points, true);
                                $mPointsText = is_array($decoded) ? implode("\n", $decoded) : $visionMission->mission_points;
                            }
                        }
                    @endphp
                    <div class="mb-3">
                        <label for="mission_points" class="form-label">Mission Key Points (Enter one per line)</label>
                        <textarea name="mission_points" id="mission_points" rows="4" class="form-control" placeholder="Curriculum co-created with employers&#10;Zero-compromise instructional quality&#10;Guaranteed portfolio development">{{ old('mission_points', $mPointsText) }}</textarea>
                    </div>

                    <!-- Mission Image -->
                    <div class="mb-3">
                        <label for="mission_image" class="form-label">Mission Graphic / Icon (Optional)</label>
                        <input type="file" name="mission_image" id="mission_image" class="form-control" accept="image/*" onchange="previewFile(this, 'missionPreview')">
                        @php
                            $mImg = (!empty($visionMission->mission_image) && file_exists(public_path($visionMission->mission_image))) ? asset($visionMission->mission_image) : asset('images/vm_target_icon_perfect.png');
                        @endphp
                        <div class="mt-2 text-center p-2 bg-light rounded border">
                            <img id="missionPreview" src="{{ $mImg }}?v={{ time() }}" alt="Mission Image" class="img-fluid rounded" style="max-height: 100px; object-fit: contain;">
                        </div>
                        @if(!empty($visionMission->mission_image) && str_starts_with($visionMission->mission_image, 'uploads/'))
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="remove_mission_image" id="remove_mission_image" value="1">
                                <label class="form-check-label text-danger small fw-semibold" for="remove_mission_image">
                                    Reset to default Mission target icon
                                </label>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="col-12">
                <div class="admin-card d-flex justify-content-between align-items-center">
                    <span class="text-muted small">Updated vision and mission will be instantly live on the public site.</span>
                    <button type="submit" class="btn btn-chalk-primary rounded-pill px-5 py-2">
                        <i class="bi bi-check-lg me-1"></i> Save Vision & Mission
                    </button>
                </div>
            </div>
        </div>
    </form>

</div>
@endsection

