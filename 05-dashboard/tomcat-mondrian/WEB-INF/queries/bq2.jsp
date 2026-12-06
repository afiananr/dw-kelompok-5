<%@ page session="true" contentType="text/html; charset=ISO-8859-1" %>
<%@ taglib uri="http://www.tonbeller.com/jpivot" prefix="jp" %>
<%@ taglib prefix="c" uri="http://java.sun.com/jstl/core" %>

<jp:xmlaQuery id="query01"
    uri="http://localhost:8080/mondrian/xmla"
    dataSource="Provider=Mondrian;DataSource=Online Sales Data Warehouse;"
    catalog="Online Sales Schema">

SELECT
{
    [Measures].[NetSales],
    [Measures].[TotalQuantity]
} ON COLUMNS,
Order(
    [Product].[Category].Members,
    [Measures].[NetSales],
    BDESC
) ON ROWS
FROM [Online Sales Cube]
WHERE (
    [Currency].[Currency].&[AUD]
)
</jp:xmlaQuery>

<c:set var="title01" scope="session">BQ2 - Product Sales Analysis</c:set>
