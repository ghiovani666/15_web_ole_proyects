import { differenceInSeconds } from "date-fns";

export const convertHexToRGB = (hex) => {
  // check if it's a rgba
  if (hex.match("rgba")) {
    let triplet = hex.slice(5).split(",").slice(0, -1).join(",");
    return triplet;
  }

  let c;
  if (/^#([A-Fa-f0-9]{3}){1,2}$/.test(hex)) {
    c = hex.substring(1).split("");
    if (c.length === 3) {
      c = [c[0], c[0], c[1], c[1], c[2], c[2]];
    }
    c = "0x" + c.join("");

    return [(c >> 16) & 255, (c >> 8) & 255, c & 255].join(",");
  }
};

export function getTimeDifference(date) {
  let difference = differenceInSeconds(new Date(), date);

  if (difference < 60) return `${Math.floor(difference)} sec`;
  else if (difference < 3600) return `${Math.floor(difference / 60)} min`;
  else if (difference < 86400) return `${Math.floor(difference / 3660)} h`;
  else if (difference < 86400 * 30) return `${Math.floor(difference / 86400)} d`;
  else if (difference < 86400 * 30 * 12) return `${Math.floor(difference / 86400 / 30)} mon`;
  else return `${(difference / 86400 / 30 / 12).toFixed(1)} y`;
}

//============= JORGE
export function listarEstadoSimple() {
  return [{ Valor: "S", Descripcion: "ACTIVO" }, { Valor: "N", Descripcion: "INACTIVO" }];
}

export function isNotEmpty(value) {
  return value !== undefined && value !== null && value !== "";
}

export function dateFormat(date, formats) {
  //console.log("Listar-formato-Fecha",dateFormat(Date.now(),"dd-MM-yyyy hh:mm"))
  if (date == null) return "";


  //   var a = "20250211";
  // var b = [a.slice(0, 4), "-", a.slice(4, 6), "-", a.slice(6, 8)].join('');
  // console.log(b);

  // var x = new Date(date);
  // console.log('%c [test]-47', 'font-size:13px; background:pink; color:#bf2c9f;', x)
  // var z = {
  //   Y: x.getFullYear(),
  //   M: x.getMonth() + 1,
  //   d: x.getDate(),
  //   h: x.getHours(),
  //   m: x.getMinutes(),
  //   s: x.getSeconds()
  // };

  // console.log('%c [test]-55', 'font-size:13px; background:pink; color:#bf2c9f;', z)
  /*
    y = y.replace(/(M+|d+|h+|m+|s+)/g, function (v) {
      return ((v.length > 1 ? "0" : "") + eval('z.' + v.slice(-1))   ).slice(-2)
    });
  
    return y.replace(/(y+)/g, function (v) {
      return x.getFullYear().toString().slice(-v.length)
    });
  */
  let result = null;
  var fechaData = new Date(date);
  const yyyy = fechaData.getFullYear();
  let mm = fechaData.getMonth() + 1; // Months start at 0!
  let dd = fechaData.getDate();

  let hh = fechaData.getHours();
  let mmm = fechaData.getMinutes();

  if (mm < 10) mm = '0' + mm;
  if (dd < 10) dd = '0' + dd;

  if (hh < 10) hh = '0' + hh;
  if (mmm < 10) mmm = '0' + mmm;

  switch (formats) {

    case "yyyyMMdd":
      result = yyyy + mm + dd;
      break;

    case "yyyy/MM/dd hh:mm":
      result = yyyy + '/' + mm + '/' + dd + ' ' + hh + ':' + mmm;
      break;

    case "yyyy-MM-dd hh:mm":
      result = yyyy + '-' + mm + '-' + dd + ' ' + hh + ':' + mmm;
      break;


    case "dd/MM/yyyy hh:mm":
      result = dd + '/' + mm + '/' + yyyy + ' ' + hh + ':' + mmm;
      break;

    case "dd-MM-yyyy hh:mm":
      result = dd + '-' + mm + '-' + yyyy + ' ' + hh + ':' + mmm;
      break;

    case "yyyy-MM-dd":
      result = yyyy + '-' + mm + '-' + dd;
      break;

    case "yyyy/MM/dd":
      result = yyyy + '/' + mm + '/' + dd;
      break;

    case "dd/MM/yyyy":
      result = dd + '/' + mm + '/' + yyyy;
      break;

    case "dd-MM-yyyy":
      result = dd + '-' + mm + '-' + yyyy;
      break;

    default:
      result = dd + '/' + mm + '/' + yyyy;
      break;
  }
  return result;

}
export function getMinusDaysBeforeAndToday(days) {
  // debugger;
  if (!isNotEmpty(days)) days = 0;
  let hoy = new Date();
  let aux = new Date();
  let antes = new Date(aux.setDate(aux.getDate() + (days * (-1))));
  let FechaInicio = new Date(antes.getFullYear(), antes.getMonth(), antes.getDate());
  let FechaFin = new Date(hoy.getFullYear(), hoy.getMonth(), hoy.getDate());
  return { FechaInicio, FechaFin }
}
export function getDayWeek(pdate) {
  let dias = ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo", ''];
  let meses = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];

  //var x = document.getElementById("fecha");
  let date = new Date(pdate);//Date(x.value.replace(/-+/g, '/'));
  var fechaNum = date.getDate();
  var mon_name = date.getMonth();
  var day_name = date.getDay() - 1;
  if (day_name < 0) day_name = 6;
  console.log("day_name", day_name);
  //demo: return  Miercoles 26 de Mayo de 2021
  return dias[day_name] + " " + fechaNum + " de " + meses[mon_name] + " de " + date.getFullYear();

}

export function getDayWeekOnlyResta(pdate) {
  let dias = ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo", ''];
  let date = new Date(pdate);//Date(x.value.replace(/-+/g, '/'));
  var day_name = date.getDay() - 1;
  if (day_name < 0) day_name = 6;
  return dias[day_name];
}
export function getDayWeekOnly(pdate) {
  let dias = ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo", ''];
  let date = new Date(pdate);//Date(x.value.replace(/-+/g, '/'));
  var day_name = date.getDay();
  if (day_name < 0) day_name = 6;
  return dias[day_name];
}

export function rtrim(str, ch) {
  let i = str.length;
  while (i-- && str.charAt(i) === ch);
  return str.substring(0, i + 1);
  // console.log(rtrim("moo      ", "o"));
}

 
export function EstadoDelProducto() {
  return [
    { Valor: 1, Descripcion: "Pendiente de confirmación" },
    { Valor: 2, Descripcion: "En preparación o en proceso" },
    { Valor: 3, Descripcion: "Empaque o en embalaje" },
    { Valor: 4, Descripcion: "Enviado o en tránsito" },
    { Valor: 5, Descripcion: "En aduanas" },
    { Valor: 6, Descripcion: "Entregado o recibido" },
    { Valor: 7, Descripcion: "Cancelado" },
    { Valor: 8, Descripcion: "Devolución" },
  ];
}
 
 export function EstadoDeEntrega() {
  return [
    { Valor: 1, Descripcion: "Pendiente de confirmación" },
    { Valor: 2, Descripcion: "En preparación o en proceso" },
    { Valor: 3, Descripcion: "Empaque o en embalaje" },
    { Valor: 4, Descripcion: "Enviado o en tránsito" },
    { Valor: 5, Descripcion: "Entregado conforme" },
    { Valor: 6, Descripcion: "Cancelado" },
    { Valor: 7, Descripcion: "Devolución" },
  ];
}

// Función auxiliar para formatear fechas
 export  function formatDateTimeForMySQL(dateString) {
    const date = new Date(dateString);
    return date.toISOString().slice(0, 19).replace('T', ' ');
}

 export function listarDimencionPaquete() {
  return [
    { Valor:"1", Descripcion: "Pequeño" },
    { Valor: "2", Descripcion: "Mediano" },
    { Valor: "3", Descripcion: "Grande" },
  ];
}
