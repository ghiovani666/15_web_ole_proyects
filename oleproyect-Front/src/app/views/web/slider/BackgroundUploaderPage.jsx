import React, { useState, useEffect } from "react";
import { useIntl } from "react-intl";
import { styled } from "@mui/material/styles";
import { SimpleCard } from "app/components";
import Grid from '@mui/material/Grid';
import Button from '@mui/material/Button';
import SaveIcon from '@mui/icons-material/Save';
import { Avatar } from "@files-ui/react";
import Badge from "@mui/material/Badge";
import { PortletHeader, PortletHeaderToolbar } from "../../../partials/content/Portlet";
import PhotoCameraIcon from "@mui/icons-material/PhotoCamera";
import FieldsetHeader from '../../../components/FieldsetHeader/FieldsetHeader';
import { authJWTConfig } from "../../../config";

export const DomainBackend = authJWTConfig.domain + "/";

const ContentBox = styled("div")(({ theme }) => ({
    margin: "2rem",
    [theme.breakpoints.down("sm")]: { margin: "1rem" }
}));

const BackgroundUploaderPage = ({ dataRowEditNew, actualizarSlider, setLoading, accessButton }) => {
    const intl = useIntl();
    const [imagenFondo, setImagenFondo] = useState(null);
    const [sliderData, setSliderData] = useState(dataRowEditNew);

    useEffect(() => {
        setSliderData(dataRowEditNew);
    }, [dataRowEditNew]);

    const handleSave = () => {
        if (!imagenFondo) {
            alert(intl.formatMessage({ id: "UPLOAD.IMAGE.ALERT" }));
            return;
        }

        const params = {
            id_slider: sliderData.id_slider,
            urlFileTem: imagenFondo,
            Activo: sliderData.Activo,
            titulo: null,
            descripcion: null
        };
        actualizarSlider(params);
    };

    const handleImageChange = (e) => {
        setImagenFondo(e);
    };

    return (
        <ContentBox className="analytics">
            <PortletHeader
                title={intl.formatMessage({ id: "ABOUT.BREADCRUMB.UPLOAD.TITLER" })}
                toolbar={
                    <PortletHeaderToolbar>
                        <Button
                            variant="outlined"
                            onClick={handleSave}
                            startIcon={<SaveIcon />}
                            // visible={accessButton.crear ? true : false}
                        >
                            {intl.formatMessage({ id: "COMMON.BUTTON.SAVE" })}
                        </Button>
                    </PortletHeaderToolbar>
                }
            />
            <SimpleCard>
                <Grid container spacing={2}>
                    <Grid item xs={12}>
                        <FieldsetHeader title={intl.formatMessage({ id: "COMMON.TITLE.SUBIR_IMAGEN" })}>
                            <div style={{ display: 'flex', justifyContent: 'center', marginTop: '20px' }}>
                                <Badge
                                    overlap="circular"
                                    anchorOrigin={{ vertical: "bottom", horizontal: "right" }}
                                    badgeContent={
                                        <PhotoCameraIcon
                                            sx={{
                                                border: "5px solid white",
                                                backgroundColor: "#ff558f",
                                                borderRadius: "50%",
                                                padding: ".2rem",
                                                width: 35,
                                                height: 35
                                            }}
                                        />
                                    }
                                >
                                    <Avatar
                                        src={imagenFondo ? imagenFondo : (sliderData.url_imagen ? DomainBackend + sliderData.url_imagen : "/assets/logos/subir_imagen.png")}
                                        alt="Imagen de Fondo"
                                        onChange={handleImageChange}
                                        style={{ width: '1000px', height: '100px' }}
                                    />
                                </Badge>
                            </div>
                        </FieldsetHeader>
                    </Grid>
                </Grid>
            </SimpleCard>
        </ContentBox>
    );
};

export default BackgroundUploaderPage;