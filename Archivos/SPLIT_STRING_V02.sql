CREATE FUNCTION SPLIT_STRING_V02 (
    str TEXT,
    delim CHAR(1)
)
RETURNS TABLE
RETURN
(
/*
SIRVE PARA DIVIDIR CADENAS EN ENTEROS. sistema_objetos
Ejemplo: "1,2,5"

*/
    WITH RECURSIVE split_cte (val, rest) AS (
        SELECT 
            SUBSTRING_INDEX(str, delim, 1),
            SUBSTRING(str, LENGTH(SUBSTRING_INDEX(str, delim, 1)) + 2)
        UNION ALL
        SELECT 
            SUBSTRING_INDEX(rest, delim, 1),
            SUBSTRING(rest, LENGTH(SUBSTRING_INDEX(rest, delim, 1)) + 2)
        FROM split_cte
        WHERE rest != ''
    )
    SELECT TRIM(val) AS val FROM split_cte
);