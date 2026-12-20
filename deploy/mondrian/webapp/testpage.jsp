<%@ page session="true" contentType="text/html; charset=ISO-8859-1" %>
<%@ taglib uri="http://www.tonbeller.com/jpivot" prefix="jp" %>
<%@ taglib uri="http://www.tonbeller.com/wcf" prefix="wcf" %>
<%@ taglib prefix="c" uri="http://java.sun.com/jstl/core" %>

<%
    // Membaca parameter query dari URL atau POST.
    String selectedQuery = request.getParameter("query");
    boolean queryWasGiven = (selectedQuery != null && !selectedQuery.trim().isEmpty());

    // Query default.
    if (!queryWasGiven) {
        selectedQuery = "xmla";
    }

    // Membatasi nama file query yang boleh dipanggil.
    String[] allowedQueries = {
        "xmla",
        "bq1_year",
        "bq1_month",
        "bq2",
        "bq3",
        "bq4",
        "bq5"
    };

    boolean validQuery = false;

    for (String q : allowedQueries) {
        if (q.equals(selectedQuery)) {
            validQuery = true;
            break;
        }
    }

    if (!validQuery) {
        selectedQuery = "xmla";
    }

    // ------------------------------------------------------------------
    // FIX: JPivot menyimpan query01, table01, navi01, dst. di session.
    // Semua file query memakai id="query01", jadi tanpa reset, query yang
    // pertama dibuka akan terus dipakai (itulah kenapa hasilnya selalu
    // sama dengan ?query=xmla). Di sini session dibersihkan setiap kali:
    //   - query yang diminta berbeda dari query sebelumnya, atau
    //   - ada parameter fresh=1 (dikirim dari olap.php saat membuka query).
    // POST dari JPivot (drill, swap axes, dll.) membawa query yang sama
    // dan tanpa fresh, jadi state navigasi tetap terjaga.
    // ------------------------------------------------------------------
    String lastQuery = (String) session.getAttribute("olapLastQuery");
    boolean fresh = "1".equals(request.getParameter("fresh"));

    if (queryWasGiven && (fresh || !selectedQuery.equals(lastQuery))) {
        java.util.Enumeration attrNames = session.getAttributeNames();
        java.util.ArrayList toRemove = new java.util.ArrayList();

        while (attrNames.hasMoreElements()) {
            toRemove.add(attrNames.nextElement());
        }

        for (int i = 0; i < toRemove.size(); i++) {
            session.removeAttribute((String) toRemove.get(i));
        }

        session.setAttribute("olapLastQuery", selectedQuery);
    }
%>

<html>
<head>
    <link rel="stylesheet" href="css/olap-theme.css">
    <title>Mondrian / JPivot Test Page</title>

    <meta http-equiv="Content-Type"
          content="text/html; charset=ISO-8859-1">

    <link rel="stylesheet" type="text/css"
          href="jpivot/table/mdxtable.css">

    <link rel="stylesheet" type="text/css"
          href="jpivot/navi/mdxnavi.css">

    <link rel="stylesheet" type="text/css"
          href="wcf/form/xform.css">

    <link rel="stylesheet" type="text/css"
          href="wcf/table/xtable.css">

    <link rel="stylesheet" type="text/css"
          href="wcf/tree/xtree.css">
</head>

<body bgcolor="white">

<form action="testpage.jsp" method="post">

    <!-- Mempertahankan parameter query ketika JPivot melakukan POST -->
    <input type="hidden"
           name="query"
           value="<%= selectedQuery %>"/>

    <!-- Memanggil file JSP berdasarkan parameter query -->
    <wcf:include
        id="include01"
        httpParam="query"
        prefix="/WEB-INF/queries/"
        suffix=".jsp"/>

    <!-- Validasi objek query JPivot -->
    <c:if test="${query01 == null}">
        <h3 style="color:red">Query "<%= selectedQuery %>" gagal dimuat.</h3>
        <p>
            File <code>/WEB-INF/queries/<%= selectedQuery %>.jsp</code> tidak ada,
            atau <code>jp:xmlaQuery</code> gagal (DataSource/catalog tidak cocok
            dengan <code>datasources.xml</code>, atau MDX salah).
            Lihat detailnya di log Tomcat (<code>logs/catalina.*.log</code> dan
            <code>logs/localhost.*.log</code>).
        </p>
        <a href="index.jsp">Back to index</a>
        </form></body></html>
        <% if (true) return; %>
    </c:if>

    <!-- JPivot table, navigator, dan forms -->
    <jp:table id="table01" query="#{query01}"/>

    <jp:navigator
        id="navi01"
        query="#{query01}"
        visible="false"/>

    <wcf:form
        id="mdxedit01"
        xmlUri="/WEB-INF/jpivot/table/mdxedit.xml"
        model="#{query01}"
        visible="false"/>

    <wcf:form
        id="sortform01"
        xmlUri="/WEB-INF/jpivot/table/sortform.xml"
        model="#{table01}"
        visible="false"/>

    <jp:print id="print01"/>

    <wcf:form
        id="printform01"
        xmlUri="/WEB-INF/jpivot/print/printpropertiesform.xml"
        model="#{print01}"
        visible="false"/>

    <jp:chart
        id="chart01"
        query="#{query01}"
        visible="false"/>

    <wcf:form
        id="chartform01"
        xmlUri="/WEB-INF/jpivot/chart/chartpropertiesform.xml"
        model="#{chart01}"
        visible="false"/>

    <wcf:table
        id="query01.drillthroughtable"
        visible="false"
        selmode="none"
        editable="true"/>

    <!-- Judul query -->
    <h2>
        <c:out value="${title01}"/>
    </h2>

    <!-- Toolbar -->
    <wcf:toolbar
        id="toolbar01"
        bundle="com.tonbeller.jpivot.toolbar.resources">

        <wcf:scriptbutton
            id="cubeNaviButton"
            tooltip="toolb.cube"
            img="cube"
            model="#{navi01.visible}"/>

        <wcf:scriptbutton
            id="mdxEditButton"
            tooltip="toolb.mdx.edit"
            img="mdx-edit"
            model="#{mdxedit01.visible}"/>

        <wcf:scriptbutton
            id="sortConfigButton"
            tooltip="toolb.table.config"
            img="sort-asc"
            model="#{sortform01.visible}"/>

        <wcf:separator/>

        <wcf:scriptbutton
            id="levelStyle"
            tooltip="toolb.level.style"
            img="level-style"
            model="#{table01.extensions.axisStyle.levelStyle}"/>

        <wcf:scriptbutton
            id="hideSpans"
            tooltip="toolb.hide.spans"
            img="hide-spans"
            model="#{table01.extensions.axisStyle.hideSpans}"/>

        <wcf:scriptbutton
            id="propertiesButton"
            tooltip="toolb.properties"
            img="properties"
            model="#{table01.rowAxisBuilder.axisConfig.propertyConfig.showProperties}"/>

        <wcf:scriptbutton
            id="nonEmpty"
            tooltip="toolb.non.empty"
            img="non-empty"
            model="#{table01.extensions.nonEmpty.buttonPressed}"/>

        <wcf:scriptbutton
            id="swapAxes"
            tooltip="toolb.swap.axes"
            img="swap-axes"
            model="#{table01.extensions.swapAxes.buttonPressed}"/>

        <wcf:separator/>

        <wcf:scriptbutton
            id="drillMember"
            tooltip="toolb.navi.member"
            radioGroup="navi"
            img="navi-member"
            model="#{table01.extensions.drillMember.enabled}"/>

        <wcf:scriptbutton
            id="drillPosition"
            tooltip="toolb.navi.position"
            radioGroup="navi"
            img="navi-position"
            model="#{table01.extensions.drillPosition.enabled}"/>

        <wcf:scriptbutton
            id="drillReplace"
            tooltip="toolb.navi.replace"
            radioGroup="navi"
            img="navi-replace"
            model="#{table01.extensions.drillReplace.enabled}"/>

        <wcf:scriptbutton
            id="drillThrough01"
            tooltip="toolb.navi.drillthru"
            img="navi-through"
            model="#{table01.extensions.drillThrough.enabled}"/>

        <wcf:separator/>

        <wcf:scriptbutton
            id="chartButton01"
            tooltip="toolb.chart"
            img="chart"
            model="#{chart01.visible}"/>

        <wcf:scriptbutton
            id="chartPropertiesButton01"
            tooltip="toolb.chart.config"
            img="chart-config"
            model="#{chartform01.visible}"/>

        <wcf:separator/>

        <wcf:scriptbutton
            id="printPropertiesButton01"
            tooltip="toolb.print.config"
            img="print-config"
            model="#{printform01.visible}"/>

        <wcf:imgbutton
            id="printpdf"
            tooltip="toolb.print"
            img="print"
            href="./Print?cube=01&type=1"/>

        <wcf:imgbutton
            id="printxls"
            tooltip="toolb.excel"
            img="excel"
            href="./Print?cube=01&type=0"/>

    </wcf:toolbar>

    <!-- Render toolbar -->
    <wcf:render
        ref="toolbar01"
        xslUri="/WEB-INF/jpivot/toolbar/htoolbar.xsl"
        xslCache="true"/>

    <p/>

    <!-- Overflow notification -->
    <c:if test="${query01.result.overflowOccured}">
        <p>
            <strong style="color:red">
                Resultset overflow occurred
            </strong>
        </p>
    </c:if>

    <!-- Navigator -->
    <wcf:render
        ref="navi01"
        xslUri="/WEB-INF/jpivot/navi/navigator.xsl"
        xslCache="true"/>

    <!-- MDX editor -->
    <c:if test="${mdxedit01.visible}">
        <h3>MDX Query Editor</h3>

        <wcf:render
            ref="mdxedit01"
            xslUri="/WEB-INF/wcf/wcf.xsl"
            xslCache="true"/>
    </c:if>

    <!-- Sort properties -->
    <wcf:render
        ref="sortform01"
        xslUri="/WEB-INF/wcf/wcf.xsl"
        xslCache="true"/>

    <!-- Chart properties -->
    <wcf:render
        ref="chartform01"
        xslUri="/WEB-INF/wcf/wcf.xsl"
        xslCache="true"/>

    <!-- Print properties -->
    <wcf:render
        ref="printform01"
        xslUri="/WEB-INF/wcf/wcf.xsl"
        xslCache="true"/>

    <!-- Render OLAP table -->
    <p/>

    <wcf:render
        ref="table01"
        xslUri="/WEB-INF/jpivot/table/mdxtable.xsl"
        xslCache="true"/>

    <p/>

    Slicer:

    <wcf:render
        ref="table01"
        xslUri="/WEB-INF/jpivot/table/mdxslicer.xsl"
        xslCache="true"/>

    <p/>

    <!-- Drill through table -->
    <wcf:render
        ref="query01.drillthroughtable"
        xslUri="/WEB-INF/wcf/wcf.xsl"
        xslCache="true"/>

    <p/>

    <!-- Render chart -->
    <wcf:render
        ref="chart01"
        xslUri="/WEB-INF/jpivot/chart/chart.xsl"
        xslCache="true"/>

    <p/>

    <a href="index.jsp">Back to index</a>

</form>

</body>
</html>
