import React from "react";
import Button from '@mui/material/Button';
import Dialog from '@mui/material/Dialog';
import DialogTitle from '@mui/material/DialogTitle';
import DialogContent from '@mui/material/DialogContent';
import DialogActions from '@mui/material/DialogActions';

const isFunctionDefined = functionName => functionName && typeof functionName === 'function';
const isNullOrUndefined = value => value === null || value === undefined;

const Confirm = ({
  isVisible,
  setIsVisible,
  setInstance,
  size,
  title,
  message,
  contentRender: userContentRender,
  onConfirm: onUserConfirm,//Es la referencia de la funcion que pinta al cargar la interfaz, esta listo para ser activado la funcion: eliminarListRowTab
  onHide: onUserHide,
  className: dialogClassName,
  confirmText,
  cancelText,
  ...rest
}) => {

  const onConfirm = () => {
    onUserConfirm();
    setIsVisible(false);
  }

  const onHide = () => {
    setIsVisible(false);
  }

  return (
    <>
      <Dialog fullWidth open={isVisible} onClose={onHide}  {...rest}>
        <DialogTitle> {title.toUpperCase() || ('Confirmation').toUpperCase()}</DialogTitle>
        <DialogContent>
          <div className="content">
            {!isNullOrUndefined(message) && <span>{message}</span>}
            {isNullOrUndefined(message) && isFunctionDefined(userContentRender) && contentRender()}
          </div>
        </DialogContent>
        <DialogActions>
          <Button className="btn-confirm" onClick={onConfirm}>{confirmText || 'Confirm'}</Button>
          <Button className="btn-cancel" onClick={onHide} variant="light">{cancelText || 'Cancel'}</Button>
        </DialogActions>
      </Dialog>
    </>
  )

}

export default Confirm;
