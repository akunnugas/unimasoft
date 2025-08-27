            <div class="content-wrapper">
              <div class="row">
                <div class="col-12 grid-margin stretch-card">
                  <div class="card">
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-4 mt-2 mb-4">
                          <h2 class="fw-bold">Portfolio Website</h2>
                        </div>
                        <div class="col-md-8 mt-2 mb-4">
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-dark btn-rounded btn-fw d-grid gap-2 d-md-block tombolTambahData" data-bs-toggle="modal" data-bs-target="#modal">
                                  + New Data
                                </button>
                            </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-lg-12 mb-3">
                          <div class="card">
                            <div class="card-body my-2">
                                <div class="table-responsive">
                                    <table class="table">
                                      <thead>
                                        <tr>
                                          <th>Logo</th>
                                          <th>Title</th>
                                          <th>Description</th>
                                          <th>Website URL</th>
                                          <th>Action</th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <tr>
                                        <?php foreach( $data['Portfolio'] as $portfolio ) : ?>
                                            <td>
                                                <img src="<?= BASEURL; ?>/img/datafoto/<?= $portfolio['img']; ?>" style="border-radius: 100%; max-width: 120px;">
                                            </td> 
                                            <td><?= $portfolio['h2']; ?></td>
                                            <td><?= $portfolio['span']; ?></td>
                                            <td>
                                              <label class="badge badge-dark"><a href="<?= $portfolio['link']; ?>"><?= $portfolio['link']; ?></a></label>
                                            </td>
                                            <td>
                                                <div class="d-flex">
                                                    <a href="<?= BASEURL; ?>/portfolio/ubah/<?= $portfolio['id'] ?>" class="btn btn-sm btn-dark btn-rounded btn-fw me-2 tampilModalUbah"  data-bs-toggle="modal" data-bs-target="#modal" data-id="<?= $portfolio['id'] ?>">
                                                        <span class="mdi mdi-pencil-outline" style="font-size: 15px;"></span>
                                                    </a>
                                                    <a href="<?= BASEURL; ?>/portfolio/hapus/<?= $portfolio['id'] ?>" class="btn btn-sm btn-danger btn-rounded btn-fw delete-button" onclick="return confirm ('Hapus data?')">
                                                        <span class="mdi mdi-trash-can" style="font-size: 15px;"></span>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach?>
                                      </tbody>
                                    </table>
                                  </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

        <!-- modal tambah data-->
        <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog" style="max-width: 610px;"> <!-- Set your custom max-width here -->
              <div class="modal-content">
                  <div class="modal-header">
                      <h5 class="formModalLabel" id="modalLabel">Add Portfolio Data</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                      <section id="basic-horizontal-layouts">
                          <div class="row match-height">
                              <div class="col-md-12 col-12">
                                              <form action="<?= BASEURL; ?>/portfolio/tambah" enctype="multipart/form-data" method="post" class="form form-horizontal">
                                                <input type="hidden" name="id" id="id">
                                                <input type="hidden" name="fotoLama" id="fotoLama">
                                                  <div class="form-body">
                                                      <div class="row">
                                                          <div class="col-md-2 mb-3">
                                                              <label>Logo</label>
                                                          </div>
                                                          <div class="col-md-10 form-group">
                                                              <input class="form-control form-control-sm" id="img" name="img" type="file" accept=".jpg, .jpeg, .png">
                                                          </div>
                                                          <div class="col-md-2 mb-3">
                                                              <label>Title</label>
                                                          </div>
                                                          <div class="col-md-10 form-group">
                                                              <input type="text" id="h2" class="form-control" name="h2" placeholder="">
                                                          </div>
                                                          <div class="col-md-2 mb-3">
                                                              <label>Description</label>
                                                          </div>
                                                          <div class="col-md-10 form-group">
                                                              <input type="text" id="span" class="form-control" name="span" placeholder="">
                                                          </div>
                                                          
                                                          <div class="col-md-2 mb-3">
                                                            <label for="web-link">URL WEB</label>
                                                          </div>
                                                          <div class="col-md-10 form-group">
                                                              <input type="url" id="link" class="form-control" name="link" placeholder="https://example.com">
                                                          </div>
                                                        
                                                      </div>
                                                  </div>
                                                  <div class="modal-footer">
                                                      <button type="submit" class="btn btn-primary ms-5">Add</button>
                                                    </div>
                                                </form>
                              </div>
                          </div>
                      </section>
                  </div>
              </div>
          </div>
        </div><!-- end modal tambah data -->

        <script>
    $(function() {
    const BASEURL = window.location.href;
    $('.tombolTambahData').on('click', function(){
        $('formModalLabel').html('Add Portfolio')
        $('.modal-footer button[type=submit]').html('Tambah Data');

    });

    $(".tampilModalUbah").click(function () {
		$("#modal").addClass("edit");
		$("#modalLabel").html("Edit Portfolio");
		$(".modal-footer button[type=submit]").html("Edit Data");
		$(".modal-body form").attr("action", `${BASEURL}/ubah`);

		const id = $(this).data("id");
        console.log(id);

		$.ajax({
            url: `${BASEURL}/getubah`,
            data: { id: id },
            method: "post",
            dataType: "json",
            success: function (data) {
                $("#fotoLama").val(data.img);
                $('#h2').val(data.h2);
                $('#span').val(data.span);
                $('#link').val(data.link);
                $('#id').val(data.id);
            },
        })
    })
});
  </script>