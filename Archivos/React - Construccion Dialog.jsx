import React, { useEffect, useState, useCallback, } from "react";
import PropTypes from "prop-types";
import Typography from '@mui/material/Typography';
import { useIntl, injectIntl } from "react-intl";
import {
  obtener_document,
} from "../../../api/web_footer.api";

import { WithLoandingPanel } from "../../../utils/withLoandingPanel";
import { Button as ButtonDev } from "devextreme-react";
import { styled } from '@mui/material/styles';
import Dialog from '@mui/material/Dialog';
import DialogTitle from '@mui/material/DialogTitle';
import DialogContent from '@mui/material/DialogContent';
import DialogActions from '@mui/material/DialogActions';
import IconButton from '@mui/material/IconButton';
import CloseIcon from '@mui/icons-material/Close';

const BootstrapDialog = styled(Dialog)(({ theme }) => ({
  '& .MuiDialogContent-root': {
    padding: theme.spacing(2),
  },
  '& .MuiDialogActions-root': {
    padding: theme.spacing(1),
  },
}));

import HtmlEditor, {
  Toolbar,
  MediaResizing,
  ImageUpload,
  Item,
} from 'devextreme-react/html-editor';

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

const ModalDocumentIndexPage = (props) => {
  const { setLoading } = props;

  const [isMultiline, setIsMultiline] = useState(true);
  const intl = useIntl();
  // const [titulo, setTitulo] = useState("Lista de Materiales");
  const [dataRowEditNew, setDataRowEditNew] = useState({});
  const [editorValue, setEditorValue] = useState(null);


  const handleClose = () => {
    props.showPopup.setisVisiblePopUp(!props.showPopup.isVisiblePopUp)
  };

  async function obtenerRegistro() {
    let resultData = await obtener_document({ id_footer_terminos: props.idFooterTerminos });
    setDataRowEditNew({ ...resultData[0], esNuevoRegistro: false });
  }

  const changeHtmlEditorDocument = (e) => {
    setEditorValue(e.value);
  }

  const grabar = () => {
    // setDataRowEditNew(e.value);   
    console.log('%c [test]-83', 'font-size:13px; background:pink; color:#bf2c9f;', editorValue)
  }



  useEffect(() => {
    obtenerRegistro();
  }, []);

  return (
    <>

      <Dialog
        sx={{ '& .MuiDialog-paper': { width: '80%', maxHeight: 435 } }}
        maxWidth="xs"
        // TransitionProps={{ onEntering: handleEntering }}
        onClose={handleClose}
        open={props.showPopup.isVisiblePopUp}

      >


        <DialogTitle sx={{ m: 0, p: 2 }} id="customized-dialog-title" className="d-flex justify-content-between">

          <Typography variant="h5" className="mf-3">
            {dataRowEditNew.titulo}
          </Typography>
          <ButtonDev
            className="clsMr-3"
            icon="save"
            type="default"
            hint={"Grabar"}
            onClick={grabar}
            useSubmitBehavior={true}
            validationGroup="FormEdicion"
          // visible={accessButton.crear ? true : false}
          />

        </DialogTitle>
        <IconButton
          aria-label="close"
          onClick={handleClose}
          sx={(theme) => ({
            position: 'absolute',
            right: 8,
            top: 8,
            color: theme.palette.grey[500],
          })}
        >
          <CloseIcon />
        </IconButton>
        <DialogContent dividers>

          <HtmlEditor
            height="725px"
            value={dataRowEditNew.descripcion}
            onValueChanged={changeHtmlEditorDocument}
          >
            <MediaResizing enabled={true} />
            <Toolbar multiline={isMultiline}>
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
              <Item name="image" />

            </Toolbar>
          </HtmlEditor>

        </DialogContent>
      </Dialog>
    </>
  );
};

ModalDocumentIndexPage.propTypes = {
  showButton: PropTypes.bool,
  selectionMode: PropTypes.string,
  uniqueId: PropTypes.string,
  contratista: PropTypes.string,
  isContratista: PropTypes.string,
  isControlarAsistencia: PropTypes.string
};
ModalDocumentIndexPage.defaultProps = {
  showButton: false,
  selectionMode: "row", //['multiple', 'row','single]
  uniqueId: "ModalDocumentIndexPage",
  contratista: "",
  isContratista: "",
  isControlarAsistencia: ""
};
export default injectIntl(WithLoandingPanel(ModalDocumentIndexPage));
