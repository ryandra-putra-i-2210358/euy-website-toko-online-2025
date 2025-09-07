@extends('layouts.app')

@section('title', 'Contact')

@section('navbar')
    @include('component.navbar')
@endsection

@section('content')
    <h1 class="contact-text">Need Help?</h1>

    <div class="contact">
        <!-- Left Contact Info -->
        <div class="contact-info">
            <div class="info-box">
                <div class="icon green">📞</div>
                <h3>Call To Us</h3>
                <p>We are available 24/7, 7 days a week.</p>
                <p>Phone: +8801611112222</p>
            </div>
            <hr>
            <div class="info-box">
                <div class="icon green">✉️</div>
                <h3>Write To US</h3>
                <p>Fill out our form and we will contact you within 24 hours.</p>
                <p>Emails: customer@exclusive.com</p>
                <p>Emails: support@exclusive.com</p>
            </div>
        </div>

        <!-- Right Form -->
        <div class="contact-form">
            <form id="messageForm" action="{{ route('messages.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="input-group">
                    <input type="text" name="name" placeholder="Your Name *" required>
                    <input type="email" name="email" placeholder="Your Email *" required>
                    <input type="tel" name="phone" placeholder="Your Phone *" required>
                </div>
                <textarea name="message" placeholder="Your Message" required></textarea>
                <button type="submit" id="submitBtn">Send Message</button>
            </form>
        </div>
    </div>
@endsection

@section('fotter')
    @include('component.fotter')
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
  document.getElementById('messageForm').addEventListener('submit', function(e) {
      e.preventDefault(); // Stop default form submission

      Swal.fire({
          title: 'Apakah Anda yakin?',
          text: 'Pastikan semua data sudah diisi dengan benar.',
          icon: 'question',
          showCancelButton: true,
          confirmButtonText: 'Ya, kirim!',
          cancelButtonText: 'Cek Lagi'
      }).then((result) => {
          if (result.isConfirmed) {
              this.submit(); // Submit form after confirmation
          }
      });
  });
  </script>

  @if(session('success'))
  <script>
      Swal.fire({
          title: 'Berhasil!',
          text: '{{ session('success') }}',
          icon: 'success',
          confirmButtonText: 'OK'
      });
  </script>
  @endif
@endpush
