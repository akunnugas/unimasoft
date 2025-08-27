        <div class="content-wrapper">
          <div class="row">
            <div class="col-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="row">
                    <?php foreach( $data['footer'] as $footer ) : ?>
                    <div class="col-lg-12 mt-2 mb-4">
                      <h2 class="fw-bold">Deskripsi</h2>
                      <h6>Footer "Deskripsi"</h6>
                    </div>
                    <div class="col-12 col-md-10 mb-3">
                      <div class="card">
                        <div class="card-body my-2">
                          <div class="row">
                            <div class="col-12 col-md-2">
                              <img class="img-lg mb-3" src="<?= BASEURL; ?>/img/datafoto/<?= $footer['img']; ?>" alt="logo">
                            </div>
                            <div class="col-12 col-md-10">
                              <p class="fs-4"><?= $footer['title']; ?></p>
                              <p class="fs-6"><?= $footer['p']; ?></p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-12 col-md-2 d-grid gap-2 d-md-block">
                      <a href="<?= BASEURL; ?>/footer/ubahDeskripsi/<?= $footer['id'] ?>" type="button" class="btn btn-dark btn-rounded btn-fw d-flex justify-content-center align-items-center ms-3 tampilModalUbah" data-bs-toggle="modal" data-bs-target="#modalDeskripsi" data-id="<?= $footer['id']; ?>">
                        <span class="d-md-none me-2 fs-5">Edit</span>
                        <span class="mdi mdi-content-save-edit-outline" style="font-size: 20px"></span>
                      </a>
                    </div>
                  <?php endforeach?>
                  </div>
                </div>
              </div>
            </div>
          </div>
      <!-- modal edit deskripsi -->
      <div class="modal fade" id="modalDeskripsi" tabindex="-1" aria-labelledby="footerdescriptionLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="modalLabelDeskripsi">Edit Deskripsi</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form action="<?= BASEURL; ?>/footer/ubahDeskripsi" enctype="multipart/form-data" method="post">
                <input type="hidden" name="id" id="id">
                <input type="hidden" name="fotoLama" id="fotoLama">
                <div class="mb-3">
                  <label for="logofooter" class="form-label">Logo</label>
                  <input class="form-control pb-4" type="file" id="img" name="img">
                </div>
                <div class="mb-3">
                  <label for="footdesk" class="form-label">Judul</label>
                  <div class="d-flex justify-content-center align-items-center mt-3">
                    <div class="form-text-area">
                      <input style="border: 1px solid #ced4da; border-radius: 15px; padding: 15px;" id="title" name="title"></input>
                    </div>
                  </div>
                </div>
                <div class="mb-3">
                  <label for="footdesk" class="form-label">Deskripsi</label>
                  <div class="d-flex justify-content-center align-items-center mt-3">
                    <div class="form-text-area">
                      <textarea style="border: 1px solid #ced4da; border-radius: 15px; padding: 15px;" id="p"
                        name="p" rows="10"
                        cols="42"></textarea>
                    </div>
                  </div>
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-dark" id="editButton">Edit</button>
              <form>
            </div>
          </div>
        </div>
      </div>

    <script>
      $(function() {
      const BASEURL = window.location.href;
      $('.tombolTambahData').on('click', function(){
          $('formModalLabel').html('Tambah Data Pengajuan')
          $('.modal-footer button[type=submit]').html('Tambah Data');

      });

      $(".tampilModalUbah").click(function () {
      $("#modalDeskripsi").addClass("edit");
      $("#modalLabelDeskripsi").html("Edit Description");
      $(".modal-footer button[type=submit]").html("Edit Data");
      $(".modal-body form").attr("action", `${BASEURL}/ubahDeskripsi`);

      const id = $(this).data("id");

      $.ajax({
              url: `${BASEURL}/getUbahDeskripsi`,
              data: { id: id },
              method: "post",
              dataType: "json",
              success: function (data) {
                  $("#fotoLama").val(data.img);
                  $('#title').val(data.title);
                  $('#p').val(data.p);
                  $('#id').val(data.id);
              },
          })
      })
  });
  </script>

    <script>
      $(function() {
      const BASEURL = window.location.href;
      $('.tombolTambahDataa').on('click', function(){
          $('formModalLabel').html('Add Footer "Opening Hours"')
          $('.modal-footer button[type=submit]').html('Add');
          $(".modal-body form").attr("action", `${BASEURL}/tambahOpen`);
      });

      $(".tampilModalUbahh").click(function () {
      $("#modalOpen").addClass("edit");
      $("#modalLabelOpen").html('Edit Footer "Opening Hours"');
      $(".modal-footer button[type=submit]").html("Edit");
      $(".modal-body form").attr("action", `${BASEURL}/ubahOpen`);

      const id = $(this).data("id");
      console.log(id);

      $.ajax({
              url: `${BASEURL}/getUbahOpen`,
              data: { id: id },
              method: "post",
              dataType: "json",
              success: function (data) {
                  $('#li').val(data.li);
                  $('#id').val(data.id);
              },
          })
      })
  });
  </script>

    <script>
      $(function() {
      const BASEURL = window.location.href;
      $('.tombolTambahDataa').on('click', function(){
          $('formModalLabel').html('Add Footer "Opening Hours"')
          $('.modal-footer button[type=submit]').html('Add');
          $(".modal-body form").attr("action", `${BASEURL}/tambahOpen`);
      });

      $(".tampilModalUbahhh").click(function () {
      $("#modalOpen").addClass("edit");
      $("#modalLabelOpen").html('Edit Footer "Opening Hours"');
      $(".modal-footer button[type=submit]").html("Edit");
      $(".modal-body form").attr("action", `${BASEURL}/ubahOpen`);

      const id = $(this).data("id");
      console.log(id);

      $.ajax({
              url: `${BASEURL}/getUbahOpen`,
              data: { id: id },
              method: "post",
              dataType: "json",
              success: function (data) {
                  $('#link').val(data.link);
                  $('#p').val(data.p);
                  $('#p').val(data.p);
                  $('#id').val(data.id);
              },
          })
      })
  });
  </script>