package servlets;

import dao.ItemDAO;
import jakarta.servlet.ServletException;
import jakarta.servlet.annotation.WebServlet;
import jakarta.servlet.http.HttpServlet;
import jakarta.servlet.http.HttpServletRequest;
import jakarta.servlet.http.HttpServletResponse;
import models.Item;
import java.io.IOException;
import java.io.PrintWriter;
import java.sql.SQLException;
import java.util.List;

@WebServlet("/export/csv")
public class ExportCsvServlet extends HttpServlet {
    private final ItemDAO itemDAO = new ItemDAO();

    @Override
    protected void doGet(HttpServletRequest request, HttpServletResponse response) throws ServletException, IOException {
        int collectionId = Integer.parseInt(request.getParameter("collectionId"));

        response.setContentType("text/csv");
        response.setHeader("Content-Disposition", "attachment; filename=\"items_collection_" + collectionId + ".csv\"");

        try (PrintWriter writer = response.getWriter()) {
            writer.println("ID,Name,Category,Value,Country,Period,History,Original Label");

            List<Item> items = itemDAO.getByCollectionId(collectionId);
            for (Item item : items) {
                writer.printf("%d,%s,%s,%s,%s,%s,%s,%b%n",
                        item.getItemId(),
                        escapeCsv(item.getItemName()),
                        escapeCsv(item.getItemCategory()),
                        item.getMarketValue(),
                        escapeCsv(item.getOriginCountry()),
                        escapeCsv(item.getUsagePeriod()),
                        escapeCsv(item.getItemHistory()),
                        item.isHasOriginalLabel()
                );
            }
        } catch (SQLException e) {
            throw new ServletException(e);
        }
    }

    private String escapeCsv(String value) {
        if (value == null) return "";
        return "\"" + value.replace("\"", "\"\"") + "\"";
    }
}