        <div class="content-wrapper">
          <div class="row">
            <div class="col-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="row">
                    <div class="col-lg-10 col-md-10 col-sm-9 col-7 mt-2 mb-4">
                      <h2 class="fw-bold">Title</h2>
                      <h6>Home "Title"</h6>
                    </div>
                    <?php foreach( $data['Home'] as $Home ) : ?>
                    <div class="col-lg-2 col-md-2 col-sm-3 col-2 d-grid gap-2 d-md-block mb-4 text-end">
                      <a type="button" href="<?= BASEURL; ?>/homeAdmin/ubah/<?= $Home['id'] ?>" style="width: 100%"
                        class="btn btn-dark btn-rounded btn-fw d-flex justify-content-center align-items-center tampilModalUbah px-3"
                        data-bs-toggle="modal" data-bs-target="#modal" data-id="<?= $Home['id'] ?>">
                        <span class="d-md-none me-2 fs-7">Edit</span>
                        <span class="mdi mdi-content-save-edit-outline" style="font-size: 25px"></span>
                      </a>
                    </div>
                    <div class="col-12 col-md-12 fs-5 mb-3">
                      <div class="card">
                        <div class="card-body my-2">
                          <div>
                            <p class="fs-6">
                              <span><?= $Home['h1']  ?></span>
                            </p>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-12 mt-4 mb-4">
                      <h2 class="fw-bold">Subtitle</h2>
                      <h6>Home "Subtitle"</h6>
                    </div>
                    <div class="col-12 col-md-12 fs-5 mb-3">
                      <div class="card">
                        <div class="card-body my-2">
                          <div class="mb-3">
                            <p class="fs-6">
                              <span>
                                <?= $Home['p']; ?>
                              </span>
                            </p>
                          </div>
                        </div>
                      </div>
                    </div>
                  <?php endforeach?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      <!-- Modal Edit Title -->
      <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="homeTitle" aria-hidden="true">
        <div class="modal-dialog modal-md">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="modalLabel">Edit Title</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form action="<?= BASEURL; ?>/homeAdmin/ubah" method="post">
              <input type="hidden" name="id" id="id">
                <div class="row g-3">
                  <div class="col-md-12">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="h1" name="h1">
                  </div>
                </div>
                <div class="row g-3 mt-2">
                  <div class="col-md-12">
                    <label for="title" class="form-label">Subtitle</label>
                    <input type="text" class="form-control" id="p" name="p">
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
		$("#modal").addClass("edit");
		$("#modalLabel").html("Edit Title");
		$(".modal-footer button[type=submit]").html("Edit Data");
		$(".modal-body form").attr("action", `${BASEURL}/ubah`);

		const id = $(this).data("id");

		$.ajax({
            url: `${BASEURL}/getubah`,
            data: { id: id },
            method: "post",
            dataType: "json",
            success: function (data) {
                $('#h1').val(data.h1);
                $('#p').val(data.p);
                $('#id').val(data.id);
            },
        })
    })
});
  </script>