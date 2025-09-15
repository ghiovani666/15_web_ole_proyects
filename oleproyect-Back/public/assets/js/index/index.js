// toastr.success('We do have the Kapua suite available.', 'Turtle Bay Resort', {timeOut: 125000})

// ::::::::::::::::::::::::::::::REGISTRAR FAVORITO ::::::::::::::::::::::::::::::::::::::::

function clsActionAdd(id_producto) {
	let formData = new FormData();
	formData.append('id_producto', id_producto)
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
			toastr.success(response.data.mensaje);
			$("#idActualizarDivFavorito" + id_producto).remove();
			$("#idActualizarDivFavoritoDiv" + id_producto).html(response.data.data);
		}

	}).catch(function () {
		console.log('FAILURE!!');
	});
}

// ::::::::::::::::::::::::::::::ELIMINAR FAVORITO ::::::::::::::::::::::::::::::::::::::::
function clsActionDelete(id_producto, id_favorito) {
	let formData = new FormData();
	formData.append('id_producto', id_producto)
	formData.append('id_favorito', id_favorito)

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
			toastr.info(response.data.mensaje);
			$("#idActualizarDivFavorito" + id_producto).remove();
			$("#idActualizarDivFavoritoDiv" + id_producto).html(response.data.data);
			// element.setAttribute('isIdFavorito','');
			// EliminarDivFavorito(isIdProducto,'')
		}

	}).catch(function () {
		console.log('FAILURE!!');
	});
}