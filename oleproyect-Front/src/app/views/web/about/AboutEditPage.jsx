import React, { useEffect, useState, useRef } from "react";
import { useIntl } from "react-intl";
import { styled } from "@mui/material/styles";
import { SimpleCard } from "app/components";
import TextArea from 'devextreme-react/text-area';
import { TextBox } from 'devextreme-react/text-box';
import Grid from '@mui/material/Grid';
import Button from '@mui/material/Button';
import SaveIcon from '@mui/icons-material/Save';
import { Avatar } from "@files-ui/react";
import Badge from "@mui/material/Badge";
import PhotoCameraIcon from "@mui/icons-material/PhotoCamera";
import { PortletHeader, PortletHeaderToolbar } from "../../../partials/content/Portlet";
import FieldsetHeader from '../../../components/FieldsetHeader/FieldsetHeader';
import { authJWTConfig } from "../../../config";

const DomainBackend = authJWTConfig.domain + "/";

const ContentBox = styled("div")(({ theme }) => ({
  margin: "2rem",
  [theme.breakpoints.down("sm")]: { margin: "1rem" },
  "&:not(:last-child)": {
    marginBottom: "3rem",
    borderBottom: "1px solid #eee",
    paddingBottom: "2rem"
  }
}));

const AboutEditPage = ({ data, onUpdate, title, accessButton }) => {
  const intl = useIntl();
  const textRefTitulo = useRef(null);
  const textRefDescripcion = useRef(null);
  const [localImage, setLocalImage] = useState(null);
  const [formValues, setFormValues] = useState({
    titulo: '',
    descripcion: ''
  });

  // Inicializar valores
  useEffect(() => {
    if (data) {
      setFormValues({
        titulo: data.titulo || '',
        descripcion: data.descripcion || ''
      });
      setLocalImage(null); // Resetear imagen al cambiar de item
    }
  }, [data]);

  const handleSave = () => {
    if (!data) return;

    const updatedData = {
      id_about: data.id_about,
      titulo: textRefTitulo.current?.instance.option('value') || formValues.titulo,
      descripcion: textRefDescripcion.current?.instance.option('value') || formValues.descripcion,
      urlFileTem: localImage,
      Activo: 'S'
    };

    onUpdate(updatedData);
  };

  const handleFieldChange = (field, value) => {
    setFormValues(prev => ({
      ...prev,
      [field]: value || ''
    }));
  };

  if (!data) return null;

  return (
    <ContentBox className="about-item">
      <PortletHeader
        title={`${title} (ID: ${data.id_about})`}
        toolbar={
          <PortletHeaderToolbar>
            <Button
              variant="contained"
              color="primary"
              onClick={handleSave}
              startIcon={<SaveIcon />}
            // disabled={!accessButton?.editar}
            >
              {intl.formatMessage({ id: "COMMON.BUTTON.SAVE" })}
            </Button>
          </PortletHeaderToolbar>
        }
      />

      <SimpleCard>
        <Grid container spacing={3}>
          <Grid item xs={12} md={4}>
            <Badge
              overlap="circular"
              anchorOrigin={{ vertical: "bottom", horizontal: "right" }}
              badgeContent={
                <PhotoCameraIcon
                  sx={{
                    border: "3px solid white",
                    backgroundColor: "primary.main",
                    borderRadius: "50%",
                    padding: ".2rem",
                    width: 30,
                    height: 30
                  }}
                />
              }
            >
              <Avatar
                src={localImage || (data.url_imagen ? `${DomainBackend}${data.url_imagen}` : "/assets/images/default-about.png")}
                alt={`Imagen ${data.titulo}`}
                onChange={(file) => setLocalImage(file)}
                style={{ width: 150, height: 150 }}
              />
            </Badge>
          </Grid>

          <Grid item xs={12} md={8}>
            <FieldsetHeader title="Información detallada">
              <TextBox
                id={`titulo-${data.id_about}`}
                className="mt-3"
                // height={70}
                ref={textRefTitulo}
                value={formValues.titulo}
                placeholder={intl.formatMessage({ id: "ABOUT.TITLE_PLACEHOLDER" })}
                label={intl.formatMessage({ id: "ABOUT.TITLE_LABEL" })}
                stylingMode="outlined"
                labelMode="floating"
                showClearButton={true}
                onValueChanged={(e) => handleFieldChange('titulo', e.value)}
              />
              <TextArea
                id={`descripcion-${data.id_about}`}
                className="mt-4"
                height={120}
                ref={textRefDescripcion}
                value={formValues.descripcion}
                placeholder={intl.formatMessage({ id: "ABOUT.DESCRIPTION_PLACEHOLDER" })}
                label={intl.formatMessage({ id: "ABOUT.DESCRIPTION_LABEL" })}
                stylingMode="outlined"
                labelMode="floating"
                showClearButton={true}
                onValueChanged={(e) => handleFieldChange('descripcion', e.value)}
              />
            </FieldsetHeader>
          </Grid>
        </Grid>
      </SimpleCard>
    </ContentBox>
  );
};

export default React.memo(AboutEditPage);