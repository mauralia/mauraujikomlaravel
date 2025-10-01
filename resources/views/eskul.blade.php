
        <x-header />
        <!-- SECTION ESKUL -->
        <div class="row my-5">
          
            <div class="col-12 text-center">
                <h2>Ekstrakurikuler</h2>
                <div class="row">
                  @foreach ($data as $item)
                    <div class="col-4 text-center">
                      <div class="card">
                        <div class="card-header ">
                            <img src=" {{ $item-> foto }}" alt="" srcset="" width="100%" >
                        </div>
                        <div class="card-body">{{ $item-> judul }}</div>
                      </div>
                    </div>
                    @endforeach
                </div>
                 
            </div>
           
        </div>
        <!-- TUTUP SECTION ESKUL -->
        <x-footer />

         