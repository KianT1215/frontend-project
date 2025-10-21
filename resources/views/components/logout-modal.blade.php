<!-- Logout Confirmation Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border: none; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
      <div class="modal-body text-center p-4">
        <p class="fw-semibold mb-2" style="font-size: 15px; color: #111827;">
          You are about to log out. Do you wish to continue?
        </p>
        <div class="d-flex justify-content-center gap-2 mt-3">
          <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm px-3 py-1" style="border-radius: 5px;">Logout</button>
          </form>
          <button type="button" class="btn btn-secondary btn-sm px-3 py-1" style="border-radius: 5px;" data-bs-dismiss="modal">
            Continue
          </button>
        </div>
      </div>
    </div>
  </div>
</div>
