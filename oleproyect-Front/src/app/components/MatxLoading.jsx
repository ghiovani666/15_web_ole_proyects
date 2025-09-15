import Box from "@mui/material/Box";
import CircularProgress from "@mui/material/CircularProgress";
import styled from "@mui/material/styles/styled";
import AppConstants from "../../../Constant";
// STYLED COMPONENT
const StyledLoading = styled("div")({
  width: "100%",
  height: "100%",
  display: "flex",
  alignItems: "center",
  justifyContent: "center",
  "& img": { width: "auto", height: "12px" },
  "& .circleProgress": {
    left: -6,
    width: "65px !important",
    height: "65px !important",
    right: 0,
    // top: "10rem",
    position: "absolute",
    top: "calc(50% - 25px)"
  },
  "& .circleProgressImagen": {
    // position: "relative",
    // top: "10rem !important",
  },

});

export default function Loading() {
  return (
    <StyledLoading>
      <Box position="relative">
        <img src={AppConstants.UrlLogos} alt="Logo" className="circleProgressImagen" />
        <CircularProgress className="circleProgress" />
      </Box>
    </StyledLoading>
  );
}
