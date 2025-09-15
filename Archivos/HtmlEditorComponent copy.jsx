import React, { useRef, useCallback, forwardRef } from "react";

import {
    HtmlEditor,
    Toolbar,
    MediaResizing,
    ImageUpload,
    Item,
} from 'devextreme-react/html-editor';
import { crear_imagen_HtmlEditor } from "../api/producto.api";

const sizeValues = ['8pt', '10pt', '12pt', '14pt', '18pt', '24pt', '36pt'];
const fontValues = [
    'Arial',
    'Courier New',
    'Georgia',
    'Impact',
    'Lucida Console',
    'Tahoma',
    'Times New Roman',
    'Verdana',
];
const headerValues = [false, 1, 2, 3, 4, 5];
const fontSizeOptions = {
    inputAttr: {
        'aria-label': 'Font size',
    },
};
const fontFamilyOptions = {
    inputAttr: {
        'aria-label': 'Font family',
    },
};
const headerOptions = {
    inputAttr: {
        'aria-label': 'Font family',
    },
};

const HtmlEditorComponent = forwardRef((props, ref) => {
    const editorRef = useRef(null);
    const fileInputRef = useRef(null);

    // Optimizado con useCallback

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

            // 4. Insertar la imagen en el editor
            editor.focus();
            const selection = editor.getSelection();
            const insertPosition = selection ? selection.index : editor.getLength();

            editor.insertEmbed(insertPosition, "extendedImage", {
                src: `${import.meta.env.VITE_AUTHJWT_DOMAIN}/${response.url}`,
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


    // Función para obtener el contenido procesado
    const getProcessedContent = useCallback(() => {
        if (!editorRef.current) return '';
        return editorRef.current.instance.option('value');
    }, []);

    // Exporta la función al componente padre
    React.useImperativeHandle(ref, () => ({
        getEditorContent: getProcessedContent,
        // Puedes agregar más métodos aquí si es necesario
        getRawContent: () => editorRef.current?.instance.option('value'),
        clearContent: () => editorRef.current?.instance.option('value', '')
    }));



    return (
        <div style={{ position: 'relative' }}>
            <HtmlEditor
                ref={editorRef}
                height="725px"
                value={props.editorValue ? props.editorValue : props.dataRowEditNew[props.indexDescription]?.descripcion}
            // onValueChanged={changeHtmlEditorDocument}
            // onClick={handleClose}

            >
                <MediaResizing
                    enabled={true}
                // allowedTargets={['img']} // Asegúrate que incluya imágenes
                />
                <ImageUpload
                    tabs={["file"]}
                    fileUploadMode="base64"
                />
                <Toolbar
                    multiline={true}
                >
                    <Item name="undo" />
                    <Item name="redo" />
                    <Item name="separator" />
                    <Item
                        name="size"
                        acceptedValues={sizeValues}
                        options={fontSizeOptions}
                    />
                    <Item
                        name="font"
                        acceptedValues={fontValues}
                        options={fontFamilyOptions}
                    />
                    <Item name="separator" />
                    <Item name="bold" />
                    <Item name="italic" />
                    <Item name="strike" />
                    <Item name="underline" />
                    <Item name="separator" />
                    <Item name="alignLeft" />
                    <Item name="alignCenter" />
                    <Item name="alignRight" />
                    <Item name="alignJustify" />
                    <Item name="separator" />
                    <Item name="orderedList" />
                    <Item name="bulletList" />
                    <Item name="separator" />
                    <Item
                        name="header"
                        acceptedValues={headerValues}
                        options={headerOptions}
                    />
                    <Item name="separator" />
                    <Item name="color" />
                    <Item name="background" />

                    <Item name="link" />
                    {/* <Item name="image" /> */}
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
});
export default HtmlEditorComponent;
