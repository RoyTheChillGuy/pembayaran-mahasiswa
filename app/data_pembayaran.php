<?php include("../conf/config.php"); ?>
   
   <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
           
                
          

            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Data Pembayaran</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                
                <br>
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Semester</th>
                    <th>ACTION</th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php
                    $query = mysqli_query($koneksi, "SELECT * FROM tb_mahasiswa");
                    while ($mhs = mysqli_fetch_array($query)) {
                    ?>
                  <tr>
                    <td><?php echo $mhs['id'];?></td>
                    <td><?php echo $mhs['nama'];?></td>
                    <td><?php echo $mhs['nim'];?></td>
                    <td><?php echo $mhs['semester'];?></td>
                    <td>
                      <a class=" view-pembayaran btn btn-sm btn-warning" data-nama="<?php echo $mhs['nama'];?>" data-nim="<?php echo $mhs['nim'];?>">View Pembayaran</a>
                    </td>
                  </tr>
                  <?php }?>
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- view data pembayaran -->
             <div id="hasil-view-pembayaran"></div>
            
               
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>


    


      <!-- modal view data -->
      <div class="modal fade" id="modal-view">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">View Data</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form method="get" action="add/tambah_data.php">
            <div class="modal-body" id="hasil-view-data">

               

              </div>
              <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
              </div>
            </form>
            </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      </div>  


<script>
  function hapus_data(data_id) {
    // alert('Data Berhasil Dihapus');
    // window.location = ("delete/hapus_data.php?id="+data_id);
    Swal.fire({
  title: "Apa anda yakin??",
  // showDenyButton: true,
  showCancelButton: true,
  confirmButtonText: "Hapus",
  confirmButtonColor: 'red'
  // denyButtonText: `Don't save`
}).then((result) => {
  /* Read more about isConfirmed, isDenied below */
  if (result.isConfirmed) {
     window.location = ("delete/hapus_data.php?id="+data_id);
  } 
});
  }
</script>