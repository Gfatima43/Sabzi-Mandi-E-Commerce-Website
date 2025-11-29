$(document).ready(function () {
  // Delete product with confirmation
  $(document).on("click", ".delete_product", function (e) {
    e.preventDefault();

    const productId = $(this).val();
    
    swal({
      title: "Are you sure?",
      text: "Once deleted, you will not be able to recover this product!",
      icon: "warning",
      buttons: true,
      dangerMode: true,
    }).then((willDelete) => {
      if (willDelete) {
        $.ajax({
          url: "code.php",
          method: "POST",
          data: {
            delete_product: true,
            product_id: productId
          },
          success: function (response) {
            if (response == 200) {
              swal("Success!", "Product deleted successfully!", "success").then(() => {
                location.reload();
              });
            } else if (response == 500) {
              swal("Error!", "Product could not be deleted. Please try again.", "error");
            } else if (response == 404) {
              swal("Error!", "Product not found.", "error");
            } else {
              swal("Error!", "An unexpected error occurred.", "error");
            }
          },
          error: function() {
            swal("Error!", "Failed to connect to server.", "error");
          }
        });
      }
    });
  });
});