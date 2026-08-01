@if(session($success ?? 'success'))
    <div id="confirmationMessage"
        class="mt-3 mb-3 bg-success text-white border border-success p-3 rounded text-center mx-auto w-50" >
        {{ session($success ?? 'success') }}
    </div>
@endif

@if(session($error ?? 'error'))
    <div id="confirmationMessage"
          class="mt-3 mb-3 bg-danger text-white border border-danger p-3 rounded text-center mx-auto w-50">
        {{ session($error ?? 'error') }}
    </div>
@endif
