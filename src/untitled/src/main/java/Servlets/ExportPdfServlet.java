package servlets;

import com.lowagie.text.Document;
import com.lowagie.text.Paragraph;
import com.lowagie.text.Table;
import com.lowagie.text.pdf.PdfWriter;
import dao.ItemDAO;
import jakarta.servlet.ServletException;
import jakarta.servlet.annotation.WebServlet;
import jakarta.servlet.http.HttpServlet;
import jakarta.servlet.http.HttpServletRequest;
import jakarta.servlet.http.HttpServletResponse;
import models.Item;
import java.io.IOException;
import java.sql.SQLException;
import java.util.List;

@WebServlet("/export/pdf")
public class ExportPdfServlet extends HttpServlet {
    private final ItemDAO itemDAO = new ItemDAO();

    @Override
    protected void doGet(HttpServletRequest request, HttpServletResponse response) throws ServletException, IOException {
        int collectionId = Integer.parseInt(request.getParameter("collectionId"));

        response.setContentType("application/pdf");
        response.setHeader("Content-Disposition", "attachment; filename=\"items_inventory.pdf\"");

        try {
            List<Item> items = itemDAO.getByCollectionId(collectionId);
            Document document = new Document();
            PdfWriter.getInstance(document, response.getOutputStream());

            document.open();
            document.add(new Paragraph("Inventory Report - Collection #" + collectionId));
            document.add(new Paragraph(" "));

            Table table = new Table(4);
            table.addCell("Name");
            table.addCell("Category");
            table.addCell("Country");
            table.addCell("Value");

            for (Item item : items) {
                table.addCell(item.getItemName());
                table.addCell(item.getItemCategory());
                table.addCell(item.getOriginCountry());
                table.addCell(item.getMarketValue().toString());
            }

            document.add(table);
            document.close();
        } catch (SQLException e) {
            throw new ServletException(e);
        }
    }
}