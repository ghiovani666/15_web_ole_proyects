
// ::::::::::::::::::::::::::::::REGISTRAR FAVORITO ::::::::::::::::::::::::::::::::::::::::
let btnFavoritoAdd = document.querySelectorAll('.clsActionAdd');
btnFavoritoAdd.forEach(element => {
	element.addEventListener('click', function () {
		let isIdFavorito = element.getAttribute('isIdFavorito');
		let isIdProducto = element.getAttribute('isIdProducto');
		let isNombreUser = element.getAttribute('isNombreUser');

		let formData = new FormData();
		formData.append('id_producto', isIdProducto)

		axios.post('home_favori/agregar_favorito',
			formData, {
			headers: {
				'Content-Type': 'multipart/form-data'
			}
		}
		).then(function (response) {
			if (response.data.state == "error") {
				Swal.fire({
					icon: 'error',
					title: 'Oops...',
					text: response.data.data,
				})
			} else if (response.data.state == "login") {
				Swal.fire({
					icon: 'error',
					title: 'Oops...',
					text: response.data.data,
					confirmButtonText: 'Ir',
					cancelButtonText: "Cancelar",
					allowEscapeKey: false,
					showCancelButton: true,
					showCloseButton: true
				}).then((result) => {
					if (result['isConfirmed']) {
						// Put your function here
						window.location = "/login"
					}
				})
			} else {
				updateDivFavorito(isIdProducto)
				Swal.fire({
					title: response.data.data,
					icon: 'success',
					text: 'Muchas Gracias ' + isNombreUser + '  se guardo a su lista de favoritos. Ingresa a la opción de favoritos!',
					confirmButtonText: 'Ir a Favoritos',
					allowOutsideClick: false,
					allowEscapeKey: false,
					cancelButtonText: "Continuar Comprando",
					showCancelButton: true,
					showCloseButton: true

				}).then((result) => {
					if (result['isConfirmed']) {
						window.location = "/web_wishlist"
						
					}
				})
			}

		}).catch(function () {
			console.log('FAILURE!!');
		});
	});
});

// ::::::::::::::::::::::::::::::ELIMINAR FAVORITO ::::::::::::::::::::::::::::::::::::::::
let btnEliminar = document.querySelectorAll('.clsActionDelete');
btnEliminar.forEach(element => {
	element.addEventListener('click', function () {
		let isIdFavorito = element.getAttribute('isIdFavorito');
		let isIdProducto = element.getAttribute('isIdProducto');
		let formData = new FormData();
		formData.append('id_favorito', isIdFavorito)

		axios.post('home_favori/eliminar_favorito',
			formData, {
			headers: {
				'Content-Type': 'multipart/form-data'
			}
		}
		).then(function (response) {

			if (response.data.state == "error") {
				Swal.fire({
					icon: 'error',
					title: 'Oops...',
					text: response.data.data,
				})
			} 
			if (response.data.state == "ok") {
				toastr.info(response.data.data);
				updateDivFavorito(isIdProducto)
			} 

		}).catch(function () {
			console.log('FAILURE!!');
		});
	});
});

function updateDivFavorito(isIdProducto)
{ 
    $( ".idActualizarDivFavorito"+isIdProducto).load(window.location.href + " .idActualizarDivFavorito"+isIdProducto );
}