
        <x-header />
        <!-- SECTION ESKUL -->
        <div class="row my-5">
          
            <div class="col-12 text-center">
                <h2>Ekstrakurikuler</h2>
                <div class="row">
                  @foreach ($data as $item)
                    <div class="col-3 text-center my-3">
                      <div class="card">
                        <div class="card-header ">
                            <img src=" {{ $item-> foto }}" alt="" srcset="" width="60%" >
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

         