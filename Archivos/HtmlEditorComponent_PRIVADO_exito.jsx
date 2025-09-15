import React, { useRef } from "react";
import { HtmlEditor, Toolbar, Item } from 'devextreme-react/html-editor';
import { crear_imagen_HtmlEditor } from "../api/producto.api";
import axios from "axios";
//https://js.devexpress.com/React/Documentation/ApiReference/UI_Components/dxHtmlEditor/Methods/#insertEmbedindex_type_config
export default function HtmlEditorComponent(props) {
    const editorRef = useRef(null);
    const fileInputRef = useRef(null);

    const handleImageUpload = async (file) => {
        try {
            if (!file) throw new Error('No se seleccionó ningún archivo');
            if (!editorRef.current) throw new Error('Editor no inicializado');

            const editor = editorRef.current.instance;

            // 1. Subir la imagen al servidor
            const formData = new FormData();
            formData.append('image', file);
            const response = await crear_imagen_HtmlEditor(formData);

            if (!response || !response.url) {
                throw new Error('Respuesta del servidor inválida o falta URL de imagen');
            }

            // 2. Obtener la imagen como blob con el token de autenticación
            const token = localStorage.getItem('accessToken');

            const imageResponse = await axios.get(`${import.meta.env.VITE_AUTHJWT_DOMAIN}/api/storage_ckeditor/${response.filename}`, {
                responseType: 'blob',
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'image/*'
                }
            });

            // 3. Crear URL local para el blob
            const blobUrl = URL.createObjectURL(imageResponse.data);


            // 4. Insertar la imagen en el editor
            editor.focus();
            const selection = editor.getSelection();
            const insertPosition = selection ? selection.index : editor.getLength();

            editor.insertEmbed(insertPosition, "extendedImage", {
                src: blobUrl,
                alt: file.name || 'Imagen subida',
                style: 'max-width: 100%; height: auto;'
            });

        } catch (error) {
            console.error('Error en handleImageUpload:', error);
            alert(`Error al subir imagen: ${error.message}`);
        }
    };

    const handleFileChange = (e) => {
        if (e.target.files?.length) {
            handleImageUpload(e.target.files[0]);
            e.target.value = ''; // Resetear el input
        }
    };

    const customToolbarButton = {
        widget: 'dxButton',
        options: {
            icon: 'image',
            onClick: () => {
                if (fileInputRef.current) {
                    fileInputRef.current.click();
                }
            }
        }
    };

    return (
        <div style={{ position: 'relative' }}>
            <HtmlEditor
                ref={editorRef}
                height={500}
                defaultValue={props.value || "<p><br></p>"}
                onValueChanged={props.onValueChanged}
            >
                <Toolbar>
                    <Item name="undo" />
                    <Item name="redo" />
                    <Item name="separator" />
                    <Item name="bold" />
                    <Item name="italic" />
                    <Item name="strike" />
                    <Item name="underline" />
                    <Item name="separator" />
                    <Item widget="dxButton" options={customToolbarButton.options} />
                </Toolbar>
            </HtmlEditor>

            <input
                type="file"
                ref={fileInputRef}
                accept="image/*"
                style={{ display: 'none' }}
                onChange={handleFileChange}
            />
        </div>
    );
}