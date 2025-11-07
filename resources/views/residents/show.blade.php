@extends('layouts.app')

@section('content')
<div class="card">
  <div class="row g-0">
    <div class="col-md-4 p-3">
      @if($resident->photo_path)
  <img src="/storage/{{ $resident->photo_path }}" class="img-fluid rounded mb-2" alt="photo" id="currentPhoto">
      @else
        <div class="border rounded p-5 text-center mb-2">No photo</div>
      @endif

      @if(session('is_admin'))
      <div class="card mt-2">
        <div class="card-body">
          <h5>Update Photo</h5>
          <div class="mb-2">
            <button type="button" class="btn btn-primary btn-sm mb-2" onclick="startCamera()">
              <i class="bi bi-camera"></i> Take Photo
            </button>
            <button type="button" class="btn btn-secondary btn-sm mb-2" onclick="document.getElementById('photoFile').click()">
              <i class="bi bi-upload"></i> Upload Photo
            </button>
          </div>

          <form id="photoForm" method="POST" action="{{ route('residents.photo', $resident) }}" enctype="multipart/form-data">
            @csrf
            <input type="file" id="photoFile" name="photo" class="d-none" accept="image/*" capture="user" onchange="handleFileSelect()">
            <input type="hidden" id="cameraCapture" name="camera_capture">
          </form>

          <!-- Camera Preview -->
          <div id="cameraContainer" style="display: none;">
            <video id="cameraPreview" class="w-100 rounded mb-2" autoplay playsinline></video>
            <button class="btn btn-primary btn-sm" onclick="capturePhoto()">
              <i class="bi bi-camera"></i> Capture
            </button>
            <button class="btn btn-secondary btn-sm" onclick="stopCamera()">
              <i class="bi bi-x"></i> Cancel
            </button>
          </div>

          <!-- Photo Preview -->
          <canvas id="photoCanvas" class="d-none"></canvas>
          <div id="previewContainer" style="display: none;">
            <img id="photoPreview" class="w-100 rounded mb-2">
            <button class="btn btn-primary btn-sm" onclick="uploadPhoto()">
              <i class="bi bi-check"></i> Use This Photo
            </button>
            <button class="btn btn-secondary btn-sm" onclick="cancelPreview()">
              <i class="bi bi-x"></i> Cancel
            </button>
          </div>
        </div>
      </div>
      @endif
    </div>
    <div class="col-md-8">
      <div class="card-body">
        <h3 class="card-title">{{ $resident->first_name }} {{ $resident->other_names }}</h3>
        <p class="mb-1"><strong>Room:</strong> {{ $resident->room_number }}</p>
        <p class="mb-1"><strong>Phone:</strong> {{ $resident->phone }}</p>
        <p class="mb-1"><strong>Email:</strong> {{ $resident->email }}</p>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
let stream = null;
let videoElement = null;

async function startCamera() {
  try {
    document.getElementById('cameraContainer').style.display = 'block';
    videoElement = document.getElementById('cameraPreview');
    stream = await navigator.mediaDevices.getUserMedia({ video: true });
    videoElement.srcObject = stream;
  } catch (err) {
    alert('Error accessing camera: ' + err.message);
  }
}

function stopCamera() {
  if (stream) {
    stream.getTracks().forEach(track => track.stop());
    stream = null;
  }
  document.getElementById('cameraContainer').style.display = 'none';
}

function capturePhoto() {
  if (!videoElement) return;

  const canvas = document.getElementById('photoCanvas');
  const context = canvas.getContext('2d');
    
  // Set canvas size to video size
  canvas.width = videoElement.videoWidth;
  canvas.height = videoElement.videoHeight;
    
  // Draw video frame to canvas
  context.drawImage(videoElement, 0, 0, canvas.width, canvas.height);
    
  // Convert to base64
  const photoData = canvas.toDataURL('image/jpeg');
    
  // Show preview
  document.getElementById('photoPreview').src = photoData;
  document.getElementById('previewContainer').style.display = 'block';
  document.getElementById('cameraCapture').value = photoData;
    
  // Stop camera
  stopCamera();
}

function cancelPreview() {
  document.getElementById('previewContainer').style.display = 'none';
  document.getElementById('cameraCapture').value = '';
}

function handleFileSelect() {
  const file = document.getElementById('photoFile').files[0];
  if (file) {
    const reader = new FileReader();
    reader.onload = function(e) {
      document.getElementById('photoPreview').src = e.target.result;
      document.getElementById('previewContainer').style.display = 'block';
      document.getElementById('cameraCapture').value = '';
    };
    reader.readAsDataURL(file);
  }
}

function uploadPhoto() {
  document.getElementById('photoForm').submit();
}
</script>
@endpush

@endsection