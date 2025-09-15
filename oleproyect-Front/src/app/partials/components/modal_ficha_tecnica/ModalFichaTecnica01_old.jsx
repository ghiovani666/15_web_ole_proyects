import React, { useState } from 'react';
import {
  Box,
  Typography,
  TextField,
  Button,
  Paper,
  Grid,
  IconButton
} from '@mui/material';
import AddCircleOutlineIcon from '@mui/icons-material/AddCircleOutline';
import DeleteOutlineIcon from '@mui/icons-material/DeleteOutline';

const ModalFichaTecnica01 = ({ onGenerarFicha }) => {
  // Estados para el formulario
  const [titulo, setTitulo] = useState('');
  const [descripcion, setDescripcion] = useState('');
  const [camposDinamicos, setCamposDinamicos] = useState([{ nombre: '', descripcion: '' }]);

  // Manejar cambios en campos dinámicos
  const handleCampoDinamicoChange = (index, field, value) => {
    const nuevosCampos = [...camposDinamicos];
    nuevosCampos[index][field] = value;
    setCamposDinamicos(nuevosCampos);
  };

  // Agregar nuevo campo dinámico
  const agregarCampoDinamico = () => {
    setCamposDinamicos([...camposDinamicos, { nombre: '', descripcion: '' }]);
  };

  // Eliminar campo dinámico
  const eliminarCampoDinamico = (index) => {
    if (camposDinamicos.length > 1) {
      const nuevosCampos = camposDinamicos.filter((_, i) => i !== index);
      setCamposDinamicos(nuevosCampos);
    }
  };

  // Generar la ficha técnica en formato JSON
  const generarFichaTecnica = () => {
    const fichaTecnica = {
      titulo,
      descripcion,
      caracteristicas: camposDinamicos
        .filter(campo => campo.nombre && campo.descripcion)
        .map(campo => ({
          nombre: campo.nombre,
          descripcion: campo.descripcion
        }))
    };

    // Si se proporcionó una función callback, llamarla con los datos
    if (onGenerarFicha) {
      onGenerarFicha(fichaTecnica);
    }

    // También puedes mostrarlo en consola para depuración
    console.log('Ficha técnica generada:', JSON.stringify(fichaTecnica, null, 2));
    
    return fichaTecnica;
  };

  return (
    <Box sx={{ maxWidth: 1200, margin: 'auto', p: 3 }}>
      <Typography variant="h4" component="h1" gutterBottom sx={{ fontWeight: 'bold', mb: 3 }}>
        Crear Ficha Técnica
      </Typography>

      <Grid container spacing={3}>
        {/* Columna izquierda - Información Básica */}
        <Grid item xs={12} md={6}>
                    <Paper elevation={3} sx={{ p: 3, height: '100%' }}>
            <Typography variant="h6" gutterBottom sx={{ fontWeight: 'bold', display: 'flex', alignItems: 'center' }}>
              Características Dinámicas
              <IconButton color="primary" onClick={agregarCampoDinamico} sx={{ ml: 1 }}>
                <AddCircleOutlineIcon />
              </IconButton>
            </Typography>

            {camposDinamicos.map((campo, index) => (
              <Box key={index} sx={{ mb: 2, p: 2, border: '1px solid #eee', borderRadius: 1 }}>
                <Grid container spacing={2} sx={{ alignItems: 'center' }}>
                  <Grid item xs={5}>
                    <TextField
                      fullWidth
                      label="Nombre"
                      variant="outlined"
                      value={campo.nombre}
                      onChange={(e) => handleCampoDinamicoChange(index, 'nombre', e.target.value)}
                    />
                  </Grid>
                  <Grid item xs={6}>
                    <TextField
                      fullWidth
                      label="Descripción"
                      variant="outlined"
                      value={campo.descripcion}
                      onChange={(e) => handleCampoDinamicoChange(index, 'descripcion', e.target.value)}
                    />
                  </Grid>
                  <Grid item xs={1}>
                    <IconButton 
                      color="error" 
                      onClick={() => eliminarCampoDinamico(index)}
                      disabled={camposDinamicos.length <= 1}
                    >
                      <DeleteOutlineIcon />
                    </IconButton>
                  </Grid>
                </Grid>
              </Box>
            ))}
          </Paper>
        </Grid>

        {/* Columna derecha - Características Dinámicas */}
        <Grid item xs={12} md={6}>

          <Paper elevation={3} sx={{ p: 3, height: '100%' }}>
            <Typography variant="h6" gutterBottom sx={{ fontWeight: 'bold' }}>
              Información Básica
            </Typography>

            <TextField
              fullWidth
              label="Título de la ficha técnica"
              variant="outlined"
              value={titulo}
              onChange={(e) => setTitulo(e.target.value)}
              sx={{ mb: 2 }}
            />

            <TextField
              fullWidth
              label="Descripción del producto"
              variant="outlined"
              multiline
              rows={10}
              value={descripcion}
              onChange={(e) => setDescripcion(e.target.value)}
              sx={{ mb: 2 }}
            />

            <Box sx={{ display: 'flex', justifyContent: 'center', mt: 2 }}>
              <Button
                variant="contained"
                size="large"
                onClick={generarFichaTecnica}
                disabled={!titulo || !descripcion}
                fullWidth
              >
                Generar Ficha Técnica
              </Button>
            </Box>
          </Paper>
        </Grid>
      </Grid>
    </Box>
  );
};

export default ModalFichaTecnica01;